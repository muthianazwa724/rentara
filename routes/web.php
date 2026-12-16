<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserItemController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\VerificationController;
use App\Models\Item;
use App\Models\Loan;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogController::class, 'index'])->name('home');
Route::get('/barang/{item}', [LoanController::class, 'show'])->name('items.show');
Route::view('/syarat-ketentuan', 'legal.terms')->name('terms');
Route::view('/kebijakan-privasi', 'legal.privacy')->name('privacy');

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    // Riwayat barang yang disewa oleh user ini
    $myLoans = Loan::with('item')->where('user_id', auth()->id())->latest()->get();

    // Daftar barang milik user ini yang disewakan ke orang lain
    $myItems = Item::with('category')->where('user_id', auth()->id())->latest()->get();

    return view('dashboard', compact('myLoans', 'myItems'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/pesan', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/pesan', [ChatController::class, 'store'])->name('chat.store');

    // Akses aman dokumen privat (KTP, Selfie, Bukti Pembayaran) khusus Admin
    Route::get('/private-file/{path}', function ($path) {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Hanya Admin yang berwenang melihat dokumen ini.');
        }

        // Cegah path traversal (../)
        if (str_contains($path, '..')) {
            abort(403, 'Path tidak valid.');
        }

        $fullPath = storage_path('app/' . ltrim($path, '/'));
        if (!file_exists($fullPath)) {
            abort(404, 'File tidak ditemukan.');
        }

        return response()->file($fullPath);
    })->where('path', '.*')->name('private.file');

    // Proses Pengajuan Sewa (User sebagai Penyewa)
    Route::post('/barang/{item}/sewa', [LoanController::class, 'store'])->name('loans.store');

    // Proses Ajukan & Edit Barang (User sebagai Pemilik Barang)
    Route::get('/sewakan-barang', [UserItemController::class, 'create'])->name('user.items.create');
    Route::post('/sewakan-barang', [UserItemController::class, 'store'])->name('user.items.store');
    Route::get('/sewakan-barang/{item}/edit', [UserItemController::class, 'edit'])->name('user.items.edit');
    Route::put('/sewakan-barang/{item}', [UserItemController::class, 'update'])->name('user.items.update');

    // Halaman Verifikasi KTP (User)
    Route::get('/verifikasi', [VerificationController::class, 'index'])->name('verification.index');
    Route::post('/verifikasi/ktp', [VerificationController::class, 'storeKtp'])->name('verification.ktp');

    // Panel Admin (Hanya untuk Persetujuan)
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/verify-ktp/{user}', [AdminController::class, 'verifyKtp'])->name('admin.verify.ktp');
    Route::post('/admin/approve-item/{item}', [AdminController::class, 'approveItem'])->name('admin.approve.item');
    Route::post('/admin/update-loan/{loan}', [AdminController::class, 'updateLoanStatus'])->name('admin.update.loan');

    // Hapus barang milik user sendiri
    Route::delete('/sewakan-barang/{item}', [UserItemController::class, 'destroy'])->name('user.items.destroy');

    // Hapus barang oleh Admin
    Route::delete('/admin/items/{item}', [AdminController::class, 'destroyItem'])->name('admin.items.destroy');

    // Kelola Diskon Event oleh Admin
    Route::post('/admin/events', [AdminController::class, 'storeEvent'])->name('admin.events.store');
    Route::delete('/admin/events/{event}', [AdminController::class, 'destroyEvent'])->name('admin.events.destroy');
});

Route::middleware(['auth'])->group(function () {
    // Route chat yang sudah ada...
    Route::post('/pesan/faq', [\App\Http\Controllers\ChatController::class, 'storeFaq'])->name('chat.faq.store');
    Route::put('/pesan/faq/{faq}', [\App\Http\Controllers\ChatController::class, 'updateFaq'])->name('chat.faq.update');
    Route::delete('/pesan/faq/{faq}', [\App\Http\Controllers\ChatController::class, 'destroyFaq'])->name('chat.faq.destroy');
});
Route::view('/tim', 'pages.team')->name('team');

require __DIR__.'/auth.php';