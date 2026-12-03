<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Item;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    public function show(Item $item)
    {
        $bookedLoans = Loan::where('item_id', $item->id)
            ->whereIn('status', ['menunggu_persetujuan', 'disetujui', 'sedang_disewa'])
            ->where('end_date', '>=', now()->toDateString())
            ->orderBy('start_date')
            ->get(['start_date', 'end_date', 'status']);

        $activeEvents = Event::where('is_active', true)->latest()->get();

        return view('items.show', compact('item', 'bookedLoans', 'activeEvents'));
    }

    // Rumus Ongkir Terbaru:
    // 0 - 1 km        = Rp 6.000
    // > 1 - 5 km      = Rp 10.000
    // > 5 - 10 km     = Rp 16.000
    // Di atas 10 km   = Rp 16.000 + (Rp 2.000 * kelebihan km dibulatkan ke atas)
    private function calculateShippingCost(string $method, float $distanceKm): int
    {
        if ($method === 'ambil_sendiri') {
            return 0;
        }

        if ($distanceKm <= 1) {
            return 6000;
        }

        if ($distanceKm <= 5) {
            return 10000;
        }

        if ($distanceKm <= 10) {
            return 16000;
        }

        $extraKm = (int) ceil($distanceKm - 10);
        return 16000 + ($extraKm * 2000);
    }

    public function store(Request $request, Item $item)
    {
        $user = Auth::user();

        if ($user->ktp_status !== 'terverifikasi') {
            return redirect()->route('verification.index')
                ->with('success', 'Silakan lengkapi dan tunggu verifikasi KTP Anda sebelum mengajukan penyewaan.');
        }

        if ($item->user_id === $user->id) {
            return back()->withErrors(['start_date' => 'Anda tidak dapat menyewa barang milik Anda sendiri.']);
        }

        $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'event_id' => 'nullable|exists:events,id',
            'delivery_method' => 'required|in:ambil_sendiri,diantar',
            'distance_km' => 'required_if:delivery_method,diantar|nullable|numeric|min:0.1|max:100',
            'delivery_address' => 'required_if:delivery_method,diantar|nullable|string|max:500',
            'payment_method' => 'required|in:qris,transfer',
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'contract_agreed' => 'accepted',
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $days = $startDate->diffInDays($endDate) + 1;

        if ($days > 7) {
            return back()->withInput()->withErrors(['end_date' => 'Durasi sewa maksimal adalah 7 hari.']);
        }

        // Cek Kalender Anti-Bentrok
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

        // Hitung Biaya
        $basePrice = $item->price_per_day * $days;

        // Diskon Event
        $discountAmount = 0;
        if ($request->filled('event_id')) {
            $event = Event::find($request->event_id);
            if ($event && $event->is_active) {
                $discountAmount = (int) round($basePrice * ($event->discount_percent / 100));
            }
        }

        // Biaya Admin tetap Rp 2.500
        $adminFee = 2500;

        // Ongkir berdasarkan jarak
        $distanceKm = ($request->delivery_method === 'diantar') ? (float) $request->distance_km : 0;
        $shippingCost = $this->calculateShippingCost($request->delivery_method, $distanceKm);

        $totalPrice = ($basePrice - $discountAmount) + $adminFee + $shippingCost;
        $dpAmount = (int) round($totalPrice * 0.5);

        // Simpan bukti pembayaran
        $proofPath = $request->file('payment_proof')->store('payments', 'public');

        Loan::create([
            'user_id' => $user->id,
            'item_id' => $item->id,
            'event_id' => $request->event_id,
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'delivery_method' => $request->delivery_method,
            'distance_km' => $distanceKm,
            'delivery_address' => $request->delivery_address,
            'contract_agreed' => true,
            'base_price' => $basePrice,
            'discount_amount' => $discountAmount,
            'deposit_amount' => $adminFee,
            'shipping_cost' => $shippingCost,
            'total_price' => $totalPrice,
            'dp_amount' => $dpAmount,
            'payment_method' => $request->payment_method,
            'payment_proof' => $proofPath,
            'status' => 'menunggu_persetujuan',
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Pengajuan sewa & bukti pembayaran berhasil dikirim! Menunggu verifikasi Admin.');
    }
}