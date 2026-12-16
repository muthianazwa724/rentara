<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VerificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('verification.index', compact('user'));
    }

    // Proses simpan data KTP & Swafoto ke private storage
    public function storeKtp(Request $request)
    {
        $request->validate([
            'ktp_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'ktp_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'ktp_selfie' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = Auth::user();

        // Hapus dokumen lama jika ada (baik di private maupun sisa public)
        if ($user->ktp_photo) {
            Storage::disk('local')->delete($user->ktp_photo);
            Storage::disk('public')->delete($user->ktp_photo);
        }
        if ($user->ktp_selfie) {
            Storage::disk('local')->delete($user->ktp_selfie);
            Storage::disk('public')->delete($user->ktp_selfie);
        }

        // Simpan ke disk 'local' (storage/app/verifications/...) agar terlindungi dari akses publik
        $ktpPath = $request->file('ktp_photo')->store('verifications/ktp', 'local');
        $selfiePath = $request->file('ktp_selfie')->store('verifications/selfie', 'local');

        $user->update([
            'ktp_name' => $request->ktp_name,
            'phone' => $request->phone,
            'ktp_photo' => $ktpPath,
            'ktp_selfie' => $selfiePath,
            'ktp_status' => 'menunggu',
        ]);

        return back()->with('success', 'Dokumen KTP berhasil dikirim dan sedang menunggu verifikasi Admin.');
    }
}