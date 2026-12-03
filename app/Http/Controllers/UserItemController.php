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
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = $request->file('image')->store('items', 'public');

        Item::create([
            'user_id' => $user->id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'image' => $imagePath,
            'price_per_day' => $request->price_per_day,
            'deposit' => 0,
            'status' => 'menunggu_persetujuan',
            'is_student_special' => $request->has('is_student_special'),
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Barang Anda berhasil diajukan dan sedang menunggu persetujuan Admin.');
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