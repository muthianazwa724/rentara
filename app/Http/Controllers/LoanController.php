<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    // Menampilkan halaman detail barang + form sewa
    public function show(Item $item)
    {
        // Ambil daftar jadwal yang sedang aktif/dipesan agar user tahu tanggal yang terblokir
        $bookedLoans = Loan::where('item_id', $item->id)
            ->whereIn('status', ['menunggu_persetujuan', 'disetujui', 'sedang_disewa'])
            ->where('end_date', '>=', now()->toDateString())
            ->orderBy('start_date')
            ->get(['start_date', 'end_date', 'status']);

        return view('items.show', compact('item', 'bookedLoans'));
    }

    // Memproses pengajuan sewa dari user
    public function store(Request $request, Item $item)
    {
        $user = Auth::user();

        // 1. Cek apakah KTP user sudah terverifikasi
        if ($user->ktp_status !== 'terverifikasi') {
            return redirect()->route('verification.index')
                ->with('success', 'Silakan lengkapi dan tunggu verifikasi KTP Anda sebelum mengajukan penyewaan.');
        }

        // 2. Validasi input form sewa
        $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'delivery_method' => 'required|in:ambil_sendiri,diantar,gosend',
            'delivery_address' => 'required_unless:delivery_method,ambil_sendiri|nullable|string|max:500',
            'contract_agreed' => 'accepted',
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $days = $startDate->diffInDays($endDate) + 1;

        // 3. Aturan durasi: minimal 1 hari, maksimal 7 hari
        if ($days > 7) {
            return back()->withInput()->withErrors(['end_date' => 'Durasi sewa maksimal adalah 7 hari.']);
        }

        // 4. Cek Kalender Anti-Bentrok di database
        $isBentrok = Loan::where('item_id', $item->id)
            ->whereIn('status', ['menunggu_persetujuan', 'disetujui', 'sedang_disewa'])
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate->toDateString(), $endDate->toDateString()])
                      ->orWhereBetween('end_date', [$startDate->toDateString(), $endDate->toDateString()])
                      ->orWhere(function ($q) use ($startDate, $endDate) {
                          $q->where('start_date', '<=', $startDate->toDateString())
                            ->where('end_date', '>=', $endDate->toDateString());
                      });
            })
            ->exists();

        if ($isBentrok) {
            return back()->withInput()->withErrors(['start_date' => 'Tanggal yang dipilih sudah dipesan orang lain. Silakan pilih tanggal lain.']);
        }

        // 5. Hitung Rincian Biaya
        $basePrice = $item->price_per_day * $days;

        // Diskon mahasiswa 15% jika status KRS terverifikasi
        $discountAmount = ($user->student_status === 'terverifikasi') ? (int) round($basePrice * 0.15) : 0;

        // Deposit lebih ringan 20% untuk mahasiswa terverifikasi dengan skor kepercayaan >= 90
        $depositAmount = ($user->student_status === 'terverifikasi' && $user->trust_score >= 90)
            ? (int) round($item->deposit * 0.8)
            : $item->deposit;

        // Ongkir: Ambil sendiri = 0, Diantar = 15.000, GoSend = 20.000
        $shippingCost = match ($request->delivery_method) {
            'diantar' => 15000,
            'gosend' => 20000,
            default => 0,
        };

        $totalPrice = ($basePrice - $discountAmount) + $depositAmount + $shippingCost;
        $dpAmount = (int) round($totalPrice * 0.5); // DP 50%

        // 6. Simpan ke tabel loans
        Loan::create([
            'user_id' => $user->id,
            'item_id' => $item->id,
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'delivery_method' => $request->delivery_method,
            'delivery_address' => $request->delivery_address,
            'contract_agreed' => true,
            'base_price' => $basePrice,
            'discount_amount' => $discountAmount,
            'deposit_amount' => $depositAmount,
            'shipping_cost' => $shippingCost,
            'total_price' => $totalPrice,
            'dp_amount' => $dpAmount,
            'status' => 'menunggu_persetujuan',
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Pengajuan sewa berhasil dikirim! Menunggu persetujuan Admin.');
    }
}