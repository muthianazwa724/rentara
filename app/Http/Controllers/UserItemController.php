<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserItemController extends Controller
{
    public function create()
    {
        $categories = Category::all();
        return view('items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->ktp_status !== 'terverifikasi') {
            return redirect()->route('verification.index')
                ->with('success', 'Silakan lengkapi dan tunggu verifikasi KTP sebelum menyewakan barang.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price_per_day' => 'required|integer|min:1000',
            'stock' => 'required|integer|min:1|max:100',
            'description' => 'nullable|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'bank_name' => 'required|string|max:50',
            'bank_account_number' => 'required|string|max:50',
            'bank_account_name' => 'required|string|max:100',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Simpan atau perbarui rekening pencairan dana milik penyedia barang
        $user->update([
            'bank_name' => $request->bank_name,
            'bank_account_number' => $request->bank_account_number,
            'bank_account_name' => $request->bank_account_name,
        ]);

        $imagePath = $request->file('image')->store('items', 'public');

        Item::create([
            'user_id' => $user->id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'image' => $imagePath,
            'price_per_day' => $request->price_per_day,
            'stock' => $request->stock,
            'deposit' => 0,
            'status' => 'menunggu_persetujuan',
            'is_student_special' => false,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Barang Anda berhasil diajukan dan sedang menunggu persetujuan Admin.');
    }

    public function edit(Item $item)
    {
        if ($item->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengedit barang ini.');
        }

        $categories = Category::all();
        return view('items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, Item $item)
    {
        if ($item->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengubah barang ini.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price_per_day' => 'required|integer|min:1000',
            'stock' => 'required|integer|min:1|max:100',
            'description' => 'nullable|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'bank_name' => 'required|string|max:50',
            'bank_account_number' => 'required|string|max:50',
            'bank_account_name' => 'required|string|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        Auth::user()->update([
            'bank_name' => $request->bank_name,
            'bank_account_number' => $request->bank_account_number,
            'bank_account_name' => $request->bank_account_name,
        ]);

        $data = [
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'price_per_day' => $request->price_per_day,
            'stock' => $request->stock,
        ];

        if ($request->hasFile('image')) {
            if ($item->image) {
                Storage::disk('public')->delete($item->image);
            }
            $data['image'] = $request->file('image')->store('items', 'public');
        }

        $item->update($data);

        return redirect()->route('dashboard')
            ->with('success', 'Perubahan detail barang berhasil disimpan.');
    }

    public function destroy(Item $item)
    {
        if ($item->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak menghapus barang ini.');
        }

        $hasActiveLoan = $item->loans()
            ->whereIn('status', ['menunggu_persetujuan', 'disetujui', 'sedang_disewa'])
            ->exists();

        if ($hasActiveLoan) {
            return back()->with('error', 'Barang tidak dapat dihapus karena sedang disewa atau memiliki pengajuan sewa aktif.');
        }

        if ($item->image) {
            Storage::disk('public')->delete($item->image);
        }

        $item->delete();

        return back()->with('success', 'Barang berhasil dihapus dari daftar Anda.');
    }
}