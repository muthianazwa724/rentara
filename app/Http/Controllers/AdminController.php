<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    private function checkAdmin()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Halaman ini khusus Admin Rentara.');
        }
    }

    public function index()
    {
        $this->checkAdmin();

        $usersToVerify = User::where('ktp_status', 'menunggu')->get();

        $pendingItems = Item::with(['category', 'owner'])
            ->where('status', 'menunggu_persetujuan')
            ->latest()
            ->get();

        $pendingPromotions = Item::with(['category', 'owner'])
            ->where('promotion_status', 'menunggu')
            ->latest()
            ->get();

        $allItems = Item::with(['category', 'owner'])
            ->where('status', '!=', 'menunggu_persetujuan')
            ->latest()
            ->get();

        $pendingLoans = Loan::with(['user', 'item', 'event'])
            ->whereIn('status', ['menunggu_persetujuan', 'disetujui', 'sedang_disewa'])
            ->latest()
            ->get();

        $events = Event::latest()->get();

        return view('admin.dashboard', compact('usersToVerify', 'pendingItems', 'pendingPromotions', 'allItems', 'pendingLoans', 'events'));
    }

    public function verifyKtp(Request $request, User $user)
    {
        $this->checkAdmin();

        $request->validate([
            'status' => 'required|in:terverifikasi,ditolak',
        ]);

        $user->update(['ktp_status' => $request->status]);
        return back()->with('success', "Status KTP milik {$user->name} diubah menjadi {$request->status}.");
    }

    public function approveItem(Request $request, Item $item)
    {
        $this->checkAdmin();

        $request->validate([
            'status' => 'required|in:tersedia,ditolak',
        ]);

        $item->update(['status' => $request->status]);
        return back()->with('success', "Barang '{$item->name}' telah diubah statusnya menjadi {$request->status}.");
    }

    public function approvePromotion(Request $request, Item $item)
    {
        $this->checkAdmin();

        $request->validate([
            'status' => 'required|in:aktif,ditolak',
        ]);

        if ($request->status === 'aktif') {
            $item->update([
                'promotion_status' => 'aktif',
                'promoted_until' => now()->addDays(7),
            ]);
            return back()->with('success', "Iklan promosi untuk '{$item->name}' resmi AKTIF selama 7 hari ke depan!");
        }

        $item->update([
            'promotion_status' => 'ditolak',
            'promoted_until' => null,
        ]);
        return back()->with('success', "Pengajuan promosi untuk '{$item->name}' ditolak.");
    }

    public function destroyItem(Item $item)
    {
        $this->checkAdmin();

        $hasActiveLoan = $item->loans()
            ->whereIn('status', ['menunggu_persetujuan', 'disetujui', 'sedang_disewa'])
            ->exists();

        if ($hasActiveLoan) {
            return back()->with('error', 'Barang tidak dapat dihapus karena sedang dalam masa sewa atau menunggu persetujuan.');
        }

        if ($item->image) {
            Storage::disk('public')->delete($item->image);
        }

        $item->delete();

        return back()->with('success', "Barang '{$item->name}' berhasil dihapus oleh Admin.");
    }

    public function updateLoanStatus(Request $request, Loan $loan)
    {
        $this->checkAdmin();

        $request->validate([
            'status' => 'required|in:disetujui,ditolak,sedang_disewa,selesai',
            'rejection_reason' => 'nullable|string|max:500',
        ]);

        $loan->update([
            'status' => $request->status,
            'rejection_reason' => $request->rejection_reason,
        ]);

        if ($request->status === 'selesai') {
            $loan->user->increment('trust_score', 5);
        }

        return back()->with('success', "Status transaksi sewa #{$loan->id} diperbarui menjadi {$request->status}.");
    }

    public function storeEvent(Request $request)
    {
        $this->checkAdmin();

        $request->validate([
            'name' => 'required|string|max:255',
            'discount_percent' => 'required|integer|min:1|max:100',
        ]);

        Event::create([
            'name' => $request->name,
            'discount_percent' => $request->discount_percent,
            'is_active' => true,
        ]);

        return back()->with('success', "Diskon Event '{$request->name}' ({$request->discount_percent}%) berhasil ditambahkan!");
    }

    public function destroyEvent(Event $event)
    {
        $this->checkAdmin();
        $event->delete();
        return back()->with('success', "Diskon Event '{$event->name}' berhasil dihapus.");
    }
}