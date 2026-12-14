<x-app-layout>
    <div class="pb-16">

        <!-- Hero Security Header -->
        <div class="relative overflow-hidden bg-slate-950 text-white pt-10 pb-20">
            <div class="absolute -top-24 -left-16 w-72 h-72 bg-indigo-600/35 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute top-0 right-0 w-72 h-72 bg-emerald-500/25 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <span class="inline-flex items-center gap-2 bg-white/10 border border-white/15 text-emerald-300 text-xs font-extrabold px-4 py-1.5 rounded-full mb-3">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                    Rentara Trust & Safety Shield
                </span>
                <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight">
                    Verifikasi Identitas (KTP) 🪪
                </h1>
                <p class="text-slate-300 text-xs sm:text-sm max-w-xl mx-auto mt-2 leading-relaxed">
                    Bikin komunitas Rentara makin aman dan bebas tipu-tipu. Data KTP kamu dienkripsi aman dan hanya diperiksa oleh Admin Rentara.
                </p>
            </div>
        </div>

        <!-- Main Card (Mengambang di Atas Hero) -->
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-10 space-y-6">

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl text-sm font-bold flex items-center gap-3 shadow-md">
                    <span class="text-lg">✅</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 px-5 py-4 rounded-2xl text-xs font-medium shadow-md">
                    <p class="font-extrabold mb-1">⚠️ Ups, cek kembali data kamu:</p>
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white/95 backdrop-blur-xl p-6 sm:p-9 rounded-3xl shadow-2xl shadow-slate-900/10 border border-slate-200/80">
                <!-- Header Status Card -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-6 border-b border-slate-100">
                    <div>
                        <h2 class="text-lg sm:text-xl font-extrabold text-slate-900">
                            Status Keamanan Akun
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Wajib terverifikasi untuk menyewa barang maupun menyewakan barang milikmu.
                        </p>
                    </div>

                    @php
                        $statusBadge = match($user->ktp_status) {
                            'terverifikasi' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                            'menunggu' => 'bg-amber-100 text-amber-800 border-amber-200',
                            'ditolak' => 'bg-rose-100 text-rose-800 border-rose-200',
                            default => 'bg-slate-100 text-slate-700 border-slate-200',
                        };
                        $statusIcon = match($user->ktp_status) {
                            'terverifikasi' => '🛡️',
                            'menunggu' => '⏳',
                            'ditolak' => '❌',
                            default => '🔒',
                        };
                    @endphp

                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-extrabold border self-start sm:self-center {{ $statusBadge }}">
                        <span>{{ $statusIcon }}</span>
                        <span>Status: {{ ucfirst($user->ktp_status) }}</span>
                    </span>
                </div>

                @if($user->ktp_status === 'terverifikasi')
                    <!-- Tampilan Kartu Verified Gen Z -->
                    <div class="mt-6 bg-gradient-to-br from-emerald-500 via-teal-600 to-indigo-700 rounded-3xl p-6 sm:p-8 text-white shadow-xl shadow-emerald-500/20 relative overflow-hidden">
                        <div class="absolute -right-10 -bottom-10 w-44 h-44 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 relative z-10">
                            <div class="space-y-2">
                                <span class="inline-flex items-center gap-1.5 bg-white/20 backdrop-blur-md text-white text-[11px] font-extrabold px-3 py-1 rounded-full">
                                    ✔ IDENTITAS TERVERIFIKASI RESMI
                                </span>
                                <h3 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                                    {{ $user->ktp_name ?? $user->name }}
                                </h3>
                                <p class="text-xs sm:text-sm text-emerald-100">
                                    📱 {{ $user->phone ?? 'Nomor terdaftar' }} • {{ $user->email }}
                                </p>
                                <p class="text-xs text-white/90 pt-2 max-w-md leading-relaxed">
                                    Yeay! Akun kamu sudah terverifikasi penuh. Sekarang kamu bebas menyewa barang kece atau menyewakan barangmu untuk dapat penghasilan tambahan! 🚀
                                </p>
                            </div>

                            <div class="w-20 h-20 shrink-0 rounded-3xl bg-white/20 backdrop-blur-md border border-white/30 flex items-center justify-center text-4xl shadow-inner">
                                🛡️
                            </div>
                        </div>

                        <div class="mt-6 pt-5 border-t border-white/20 flex flex-wrap gap-3 relative z-10">
                            <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-2xl text-xs font-extrabold bg-white text-slate-900 hover:bg-indigo-50 shadow-sm transition">
                                ✨ Jelajah Katalog Barang
                            </a>
                            <a href="{{ route('user.items.create') }}" class="px-5 py-2.5 rounded-2xl text-xs font-extrabold bg-slate-900/40 hover:bg-slate-900/60 border border-white/25 text-white transition">
                                + Sewakan Barang Saya
                            </a>
                        </div>
                    </div>
                @else
                    <!-- Banner Info jika Menunggu / Ditolak -->
                    @if($user->ktp_status === 'menunggu')
                        <div class="mt-6 bg-amber-50 border border-amber-200 p-4 rounded-2xl text-xs text-amber-900 flex items-center gap-3">
                            <span class="text-2xl">⏳</span>
                            <div>
                                <p class="font-extrabold">Pengajuan KTP Sedang Ditinjau Admin</p>
                                <p class="mt-0.5 text-amber-800">Tim Rentara sedang mengecek kesesuaian data kamu. Kamu juga bisa mengirim ulang di bawah jika ada foto yang salah unggah.</p>
                            </div>
                        </div>
                    @elseif($user->ktp_status === 'ditolak')
                        <div class="mt-6 bg-rose-50 border border-rose-200 p-4 rounded-2xl text-xs text-rose-900 flex items-center gap-3">
                            <span class="text-2xl">⚠️</span>
                            <div>
                                <p class="font-extrabold">Pengajuan KTP Sebelumnya Ditolak</p>
                                <p class="mt-0.5 text-rose-800">Pastikan foto KTP dan selfie terlihat jelas, tidak blur, dan tidak terpotong lalu kirim ulang di bawah ini ya.</p>
                            </div>
                        </div>
                    @endif

                    <!-- Panduan Singkat -->
                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                        <div class="bg-slate-50 border border-slate-200/70 p-3.5 rounded-2xl flex items-center gap-2.5">
                            <span class="text-lg">💡</span>
                            <span class="text-slate-600 font-medium">Pastikan pencahayaan terang & tulisan KTP terbaca</span>
                        </div>
                        <div class="bg-slate-50 border border-slate-200/70 p-3.5 rounded-2xl flex items-center gap-2.5">
                            <span class="text-lg">🤳</span>
                            <span class="text-slate-600 font-medium">Wajah & KTP terlihat jelas dalam 1 frame selfie</span>
                        </div>
                        <div class="bg-slate-50 border border-slate-200/70 p-3.5 rounded-2xl flex items-center gap-2.5">
                            <span class="text-lg">🔒</span>
                            <span class="text-slate-600 font-medium">Privasi aman & tidak dipublikasikan ke umum</span>
                        </div>
                    </div>

                    <!-- Form Unggah KTP -->
                    <form action="{{ route('verification.ktp') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-5">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Nama Lengkap Sesuai KTP
                                </label>
                                <input type="text" name="ktp_name" value="{{ old('ktp_name', $user->ktp_name) }}" placeholder="Masukkan nama lengkap..." required
                                       class="block w-full bg-slate-50 border-slate-200 rounded-2xl text-sm font-semibold px-4 py-3 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                            </div>
                            <div>
                                <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Nomor WhatsApp / HP Aktif
                                </label>
                                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890" required
                                       class="block w-full bg-slate-50 border-slate-200 rounded-2xl text-sm font-semibold px-4 py-3 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Upload Foto KTP + Live Preview -->
                            <div class="bg-slate-50/80 border-2 border-dashed border-slate-300 hover:border-indigo-400 rounded-2xl p-4 transition">
                                <label class="block text-xs font-extrabold text-slate-800 mb-1">
                                    🪪 Foto KTP Asli (Maks. 2MB)
                                </label>
                                <p class="text-[11px] text-slate-400 mb-3">Format JPG, PNG, atau WEBP</p>
                                <input type="file" name="ktp_photo" accept="image/*" required onchange="previewImage(this, 'preview_ktp')"
                                       class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-extrabold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 cursor-pointer">
                                <img id="preview_ktp" class="hidden mt-3 w-full h-36 object-cover rounded-xl border border-slate-200 shadow-sm" alt="Preview KTP">
                            </div>

                            <!-- Upload Selfie KTP + Live Preview -->
                            <div class="bg-slate-50/80 border-2 border-dashed border-slate-300 hover:border-fuchsia-400 rounded-2xl p-4 transition">
                                <label class="block text-xs font-extrabold text-slate-800 mb-1">
                                    🤳 Foto Selfie Memegang KTP (Maks. 2MB)
                                </label>
                                <p class="text-[11px] text-slate-400 mb-3">Pastikan wajah tidak tertutup KTP</p>
                                <input type="file" name="ktp_selfie" accept="image/*" required onchange="previewImage(this, 'preview_selfie')"
                                       class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-extrabold file:bg-fuchsia-600 file:text-white hover:file:bg-fuchsia-700 cursor-pointer">
                                <img id="preview_selfie" class="hidden mt-3 w-full h-36 object-cover rounded-xl border border-slate-200 shadow-sm" alt="Preview Selfie">
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-600 text-white font-extrabold text-sm py-3.5 rounded-2xl shadow-lg shadow-indigo-500/30 hover:shadow-xl hover:-translate-y-0.5 transition-all">
                            🚀 Kirim Verifikasi KTP Sekarang
                        </button>
                    </form>
                @endif
            </div>

        </div>
    </div>

    <script>
        function previewImage(input, targetId) {
            const preview = document.getElementById(targetId);
            if (input.files && input.files[0] && preview) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</x-app-layout>