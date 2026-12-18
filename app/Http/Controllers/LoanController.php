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
        $item->load(['owner', 'category']);

        $bookedLoans = $item->loans()
            ->whereIn('status', ['menunggu_persetujuan', 'disetujui', 'sedang_disewa'])
            ->get(['start_date', 'end_date', 'quantity', 'status']);

        $activeEvents = Event::where('is_active', true)->get();

        return view('items.show', compact('item', 'bookedLoans', 'activeEvents'));
    }

    private function calculateShippingCost(string $method, float $distanceKm): int
    {
        if ($method === 'ambil_sendiri') {
            return 0;
        }

        if ($distanceKm <= 1) {
            return 6000;
        } elseif ($distanceKm <= 5) {
            return 10000;
        } elseif ($distanceKm <= 10) {
            return 16000;
        } else {
            $extraKm = (int) ceil($distanceKm - 10);
            return 16000 + ($extraKm * 2000);
        }
    }

    public function store(Request $request, Item $item)
    {
        $user = Auth::user();

        if ($user->ktp_status !== 'terverifikasi') {
            return back()->withErrors([
                'verification' => 'Akun Anda belum terverifikasi KTP. Silakan lengkapi verifikasi terlebih dahulu.'
            ]);
        }

        if ($item->user_id === $user->id) {
            return back()->withErrors([
                'owner' => 'Anda tidak dapat menyewa barang milik Anda sendiri.'
            ]);
        }

        $maxStock = max(1, (int) $item->stock);

        $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'quantity' => "required|integer|min:1|max:{$maxStock}",
            'delivery_method' => 'required|in:ambil_sendiri,diantar',
            'distance_km' => 'nullable|numeric|min:0.1|max:50',
            'delivery_address' => 'required_if:delivery_method,diantar|nullable|string|max:500',
            'event_id' => 'nullable|exists:events,id',
            'payment_method' => 'required|in:qris,transfer',
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'contract_agreed' => 'accepted',
        ], [
            'payment_proof.required' => 'Anda wajib mengunggah bukti pembayaran terlebih dahulu.',
            'delivery_address.required_if' => 'Alamat pengantaran wajib diisi jika memilih metode Diantar Kurir.',
        ]);

        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);
        $totalDays = $start->diffInDays($end) + 1;
        $quantity = (int) $request->quantity;

        if ($totalDays > 7) {
            return back()->withErrors(['end_date' => 'Durasi maksimal penyewaan adalah 7 hari.']);
        }

        // Hitung total unit yang sudah dipesan pada rentang tanggal yang bertabrakan
        $bookedQty = $item->loans()
            ->whereIn('status', ['menunggu_persetujuan', 'disetujui', 'sedang_disewa'])
            ->where(function ($query) use ($start, $end) {
                $query->whereBetween('start_date', [$start, $end])
                      ->orWhereBetween('end_date', [$start, $end])
                      ->orWhere(function ($q) use ($start, $end) {
                          $q->where('start_date', '<=', $start)
                            ->where('end_date', '>=', $end);
                      });
            })
            ->sum('quantity');

        $remainingStock = $maxStock - $bookedQty;

        if ($quantity > $remainingStock) {
            return back()->withErrors([
                'quantity' => $remainingStock > 0
                    ? "Stok tidak mencukupi pada tanggal tersebut. Sisa tersedia hanya {$remainingStock} unit."
                    : 'Maaf, seluruh stok barang ini sudah habis dipesan pada tanggal yang Anda pilih.'
            ]);
        }

        // Hitung biaya sewa (Harga/hari * Jumlah Hari * Kuantitas Pinjam)
        $basePrice = $item->price_per_day * $totalDays * $quantity;
        $discountAmount = 0;

        if ($request->filled('event_id')) {
            $event = Event::find($request->event_id);
            if ($event && $event->is_active) {
                $discountAmount = (int) round($basePrice * ($event->discount_percent / 100));
            }
        }

        // Biaya layanan / komisi Rentara 7% dari subtotal harga sewa
        $subtotalSewa = $basePrice - $discountAmount;
        $adminFee = (int) round($subtotalSewa * 0.07);

        $distanceKm = $request->delivery_method === 'diantar' ? (float) ($request->distance_km ?? 1) : 0;
        $shippingCost = $this->calculateShippingCost($request->delivery_method, $distanceKm);

        $totalPrice = $subtotalSewa + $adminFee + $shippingCost;

        // Simpan bukti pembayaran ke private storage ('local') agar tidak terekspos secara publik
        $proofPath = $request->file('payment_proof')->store('payments', 'local');

        Loan::create([
            'user_id' => $user->id,
            'item_id' => $item->id,
            'quantity' => $quantity,
            'event_id' => $request->event_id,
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'total_days' => $totalDays,
            'delivery_method' => $request->delivery_method,
            'distance_km' => $distanceKm,
            'delivery_address' => $request->delivery_address,
            'base_price' => $basePrice,
            'discount_amount' => $discountAmount,
            'deposit_amount' => 0,
            'fine_amount' => 0,
            'admin_fee' => $adminFee,
            'shipping_cost' => $shippingCost,
            'total_price' => $totalPrice,
            'dp_amount' => $totalPrice,
            'deposit_amount' => 0,
            'payment_method' => $request->payment_method,
            'payment_proof' => $proofPath,
            'contract_agreed' => true,
            'status' => 'menunggu_persetujuan',
        ]);

        return redirect()->route('dashboard')
            ->with('success', "Pengajuan sewa ({$quantity} unit) & bukti bayar berhasil dikirim! Menunggu verifikasi Admin Rentara.");
    }
}