<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        $usersToVerify = User::where('ktp_status', 'menunggu')
            ->orWhere('student_status', 'menunggu')
            ->get();

        $pendingItems = Item::with(['category', 'owner'])
            ->where('status', 'menunggu_persetujuan')
            ->latest()
            ->get();

        $pendingLoans = Loan::with(['user', 'item'])
            ->whereIn('status', ['menunggu_persetujuan', 'disetujui', 'sedang_disewa'])
            ->latest()
            ->get();

        return view('admin.dashboard', compact('usersToVerify', 'pendingItems', 'pendingLoans'));
    }

    public function verifyKtp(Request $request, User $user)
    {
        $this->checkAdmin();
        $user->update(['ktp_status' => $request->status]);
        return back()->with('success', "Status KTP milik {$user->name} diubah menjadi {$request->status}.");
    }

    public function verifyStudent(Request $request, User $user)
    {
        $this->checkAdmin();
        $user->update(['student_status' => $request->status]);
        return back()->with('success', "Status Mahasiswa milik {$user->name} diubah menjadi {$request->status}.");
    }

    // Persetujuan Barang dari User
    public function approveItem(Request $request, Item $item)
    {
        $this->checkAdmin();
        $item->update(['status' => $request->status]); // 'tersedia' atau 'ditolak'
        return back()->with('success', "Barang '{$item->name}' telah diubah statusnya menjadi {$request->status}.");
    }

    // Persetujuan & Status Transaksi Sewa
    public function updateLoanStatus(Request $request, Loan $loan)
    {
        $this->checkAdmin();
        $loan->update([
            'status' => $request->status,
            'rejection_reason' => $request->rejection_reason,
        ]);

        // Jika sewa selesai, tambah skor kepercayaan penyewa +5
        if ($request->status === 'selesai') {
            $loan->user->increment('trust_score', 5);
        }

        return back()->with('success', "Status transaksi sewa #{$loan->id} diperbarui menjadi {$request->status}.");
    }
}