<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('verification.index', compact('user'));
    }

    // Proses simpan data KTP
    public function storeKtp(Request $request)
    {
        $request->validate([
            'ktp_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'ktp_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'ktp_selfie' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = Auth::user();
        $ktpPath = $request->file('ktp_photo')->store('verifications/ktp', 'public');
        $selfiePath = $request->file('ktp_selfie')->store('verifications/selfie', 'public');

        $user->update([
            'ktp_name' => $request->ktp_name,
            'phone' => $request->phone,
            'ktp_photo' => $ktpPath,
            'ktp_selfie' => $selfiePath,
            'ktp_status' => 'menunggu',
        ]);

        return back()->with('success', 'Dokumen KTP berhasil dikirim dan sedang menunggu verifikasi Admin.');
    }

    // Proses simpan data KRS Mahasiswa
    public function storeKrs(Request $request)
    {
        $request->validate([
            'krs_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = Auth::user();
        $krsPath = $request->file('krs_photo')->store('verifications/krs', 'public');

        $user->update([
            'krs_photo' => $krsPath,
            'student_status' => 'menunggu',
        ]);

        return back()->with('success', 'Foto KRS berhasil dikirim dan sedang menunggu persetujuan Admin.');
    }
}