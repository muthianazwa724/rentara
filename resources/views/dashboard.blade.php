<x-app-layout>
    <div x-data="{ activeTab: 'semua' }" class="pb-16">

        <!-- Hero Personal Banner -->
        <div class="relative overflow-hidden bg-slate-950 text-white pt-10 pb-20">
            <div class="absolute -top-24 -left-16 w-72 h-72 bg-indigo-600/35 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute top-0 right-0 w-72 h-72 bg-fuchsia-600/25 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 shrink-0 rounded-2xl bg-gradient-to-tr from-indigo-500 via-violet-500 to-fuchsia-500 flex items-center justify-center text-white font-extrabold text-2xl shadow-lg shadow-indigo-500/30 uppercase">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div>
                        <span class="inline-flex items-center gap-1.5 bg-white/10 border border-white/15 text-indigo-200 text-[11px] font-bold px-3 py-0.5 rounded-full mb-1.5">
                            ✨ Member Rentara
                        </span>
                        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                            Halo, {{ Auth::user()->name }}! 👋
                        </h1>
                        <p class="text-slate-300 text-xs sm:text-sm mt-0.5">
                            Pantau penyewaan aktif, pesanan masuk, skor kepercayaan, dan barang yang kamu sewakan di sini.
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('home') }}" class="px-4 py-2.5 rounded-2xl text-xs font-extrabold bg-white/10 hover:bg-white/20 border border-white/15 backdrop-blur-md transition">
                        🔍 Jelajah Barang
                    </a>
                    <a href="{{ route('user.items.create') }}" class="px-5 py-2.5 rounded-2xl text-xs font-extrabold bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-white shadow-lg shadow-emerald-500/25 hover:-translate-y-0.5 transition-all">
                        + Sewakan Barang Saya
                    </a>
                </div>
            </div>
        </div>

        <!-- 4 Kartu Status & Gamifikasi Mengambang -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-10">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Kartu 1: Verifikasi KTP -->
                <div class="bg-white/95 backdrop-blur-xl p-5 rounded-3xl shadow-xl shadow-slate-900/5 border border-slate-200/80 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="w-10 h-10 rounded-2xl {{ Auth::user()->ktp_status === 'terverifikasi' ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-100 text-amber-600' }} flex items-center justify-center text-lg">
                                🪪
                            </span>
                            <span class="text-[11px] font-extrabold px-2.5 py-0.5 rounded-full {{ Auth::user()->ktp_status === 'terverifikasi' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                Identitas
                            </span>
                        </div>
                        <p class="text-xs font-semibold text-slate-400 mt-3">Status Verifikasi KTP</p>
                        <p class="text-xl font-extrabold mt-0.5 capitalize {{ Auth::user()->ktp_status === 'terverifikasi' ? 'text-emerald-600' : 'text-amber-600' }}">
                            {{ Auth::user()->ktp_status === 'terverifikasi' ? 'Terverifikasi ✔' : Auth::user()->ktp_status }}
                        </p>
                    </div>
                    @if(Auth::user()->ktp_status !== 'terverifikasi')
                        <a href="{{ route('verification.index') }}" class="mt-2 inline-flex items-center text-xs font-extrabold text-indigo-600 hover:text-indigo-700">
                            Lengkapi KTP sekarang →
                        </a>
                    @else
                        <p class="text-[11px] text-slate-400 mt-2">Akun siap menyewa & menyewakan</p>
                    @endif
                </div>

                <!-- Kartu 2: Skor Kepercayaan (Gamifikasi) -->
                @php
                    $score = (int) (Auth::user()->trust_score ?? 100);
                    $progress = min(100, max(10, round(($score / 150) * 100)));
                @endphp
                <div class="bg-white/95 backdrop-blur-xl p-5 rounded-3xl shadow-xl shadow-slate-900/5 border border-slate-200/80 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="w-10 h-10 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-lg">⭐</span>
                            <span class="text-[11px] font-extrabold bg-indigo-50 text-indigo-700 px-2.5 py-0.5 rounded-full">
                                {{ $score >= 120 ? '👑 Sultan Renter' : '⚡ Trusted User' }}
                            </span>
                        </div>
                        <p class="text-xs font-semibold text-slate-400 mt-3">Skor Kepercayaan</p>
                        <p class="text-xl font-extrabold mt-0.5 text-indigo-700">{{ $score }} Poin</p>
                    </div>
                    <div class="mt-2">
                        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-indigo-500 to-fuchsia-500 rounded-full" style="width: {{ $progress }}%"></div>
                        </div>
                        <p class="text-[10px] text-slate-400 mt-1">+5 poin tiap sewa selesai tepat waktu</p>
                    </div>
                </div>

                <!-- Kartu 3: Total Penyewaan -->
                <button type="button" @click="activeTab = activeTab === 'sewa' ? 'semua' : 'sewa'"
                        :class="activeTab === 'sewa' ? 'ring-2 ring-indigo-600 bg-white' : 'bg-white/95 hover:-translate-y-1'"
                        class="text-left backdrop-blur-xl p-5 rounded-3xl shadow-xl shadow-slate-900/5 border border-slate-200/80 transition-all">
                    <div class="flex items-center justify-between">
                        <span class="w-10 h-10 rounded-2xl bg-fuchsia-100 text-fuchsia-600 flex items-center justify-center text-lg">🛍️</span>
                        <span class="text-[11px] font-extrabold bg-fuchsia-50 text-fuchsia-700 px-2.5 py-0.5 rounded-full">Penyewa</span>
                    </div>
                    <p class="text-xs font-semibold text-slate-400 mt-3">Riwayat Penyewaan</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $myLoans->count() }} <span class="text-xs font-semibold text-slate-400">Transaksi</span></p>
                </button>

                <!-- Kartu 4: Pesanan Masuk & Barang Disewakan -->
                <button type="button" @click="activeTab = activeTab === 'masuk' ? 'semua' : 'masuk'"
                        :class="activeTab === 'masuk' ? 'ring-2 ring-emerald-500 bg-white' : 'bg-white/95 hover:-translate-y-1'"
                        class="text-left backdrop-blur-xl p-5 rounded-3xl shadow-xl shadow-slate-900/5 border border-slate-200/80 transition-all">
                    <div class="flex items-center justify-between">
                        <span class="w-10 h-10 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-lg">💰</span>
                        <span class="text-[11px] font-extrabold bg-emerald-50 text-emerald-700 px-2.5 py-0.5 rounded-full">Pemilik</span>
                    </div>
                    <p class="text-xs font-semibold text-slate-400 mt-3">Barang Disewa Orang</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $incomingLoans->count() }} <span class="text-xs font-semibold text-slate-400">Pesanan</span></p>
                </button>
            </div>

            <!-- Bar Filter Tab -->
            <div class="flex items-center gap-2 overflow-x-auto pt-6 pb-2">
                <button type="button" @click="activeTab = 'semua'"
                        :class="activeTab === 'semua' ? 'bg-slate-900 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:border-indigo-300'"
                        class="shrink-0 px-4 py-2 rounded-full text-xs font-extrabold transition">
                    ✨ Tampilkan Semua
                </button>
                <button type="button" @click="activeTab = 'sewa'"
                        :class="activeTab === 'sewa' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:border-indigo-300'"
                        class="shrink-0 px-4 py-2 rounded-full text-xs font-extrabold transition">
                    🛍️ Riwayat Penyewaan Saya ({{ $myLoans->count() }})
                </button>
                <button type="button" @click="activeTab = 'masuk'"
                        :class="activeTab === 'masuk' ? 'bg-fuchsia-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:border-fuchsia-300'"
                        class="shrink-0 px-4 py-2 rounded-full text-xs font-extrabold transition">
                    💰 Pesanan Masuk Barang Saya ({{ $incomingLoans->count() }})
                </button>
                <button type="button" @click="activeTab = 'etalase'"
                        :class="activeTab === 'etalase' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:border-emerald-300'"
                        class="shrink-0 px-4 py-2 rounded-full text-xs font-extrabold transition">
                    📦 Barang Milik Saya ({{ $myItems->count() }})
                </button>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 space-y-8">

            <!-- Alert Notifikasi -->
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl text-sm font-bold flex items-center gap-3 shadow-sm">
                    <span class="text-lg">✅</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-4 rounded-2xl text-sm font-bold flex items-center gap-3 shadow-sm">
                    <span class="text-lg">⚠️</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Bagian 1: Riwayat Penyewaan Saya -->
            <div x-show="activeTab === 'semua' || activeTab === 'sewa'" x-transition class="bg-white/95 backdrop-blur-xl p-6 sm:p-8 rounded-3xl shadow-lg shadow-slate-900/5 border border-slate-200/80">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6">
                    <div>
                        <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 flex items-center gap-2">
                            <span>🛍️</span> Riwayat Penyewaan Saya
                            <span class="text-xs font-extrabold bg-indigo-100 text-indigo-700 px-2.5 py-0.5 rounded-full">{{ $myLoans->count() }}</span>
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">Daftar barang yang pernah dan sedang kamu sewa di Rentara</p>
                    </div>
                </div>

                @if($myLoans->isEmpty())
                    <div class="bg-slate-50 border border-dashed border-slate-200 rounded-2xl p-10 text-center">
                        <span class="text-4xl block mb-2">🛒</span>
                        <h4 class="font-extrabold text-slate-800 text-sm">Belum ada riwayat penyewaan nih!</h4>
                        <p class="text-xs text-slate-500 mt-1 mb-4">Yuk cari kamera, tenda camping, atau perlengkapan acara favoritmu sekarang.</p>
                        <a href="{{ route('home') }}" class="inline-flex items-center px-5 py-2.5 rounded-full text-xs font-extrabold bg-indigo-600 text-white hover:bg-indigo-700 shadow-sm transition">
                            ✨ Eksplor Katalog Barang
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto rounded-2xl border border-slate-200/80">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-900 text-slate-200 text-xs uppercase tracking-wider">
                                <tr>
                                    <th class="p-4">Barang</th>
                                    <th class="p-4">Tanggal Sewa</th>
                                    <th class="p-4">Total Tagihan (Lunas)</th>
                                    <th class="p-4">Status</th>
                                    <th class="p-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach($myLoans as $loan)
                                    @php
                                        $badgeStyle = match($loan->status) {
                                            'selesai' => 'bg-emerald-100 text-emerald-800',
                                            'ditolak' => 'bg-rose-100 text-rose-800',
                                            'sedang_disewa' => 'bg-indigo-100 text-indigo-800',
                                            'disetujui' => 'bg-blue-100 text-blue-800',
                                            default => 'bg-amber-100 text-amber-800',
                                        };
                                    @endphp
                                    <tr class="hover:bg-indigo-50/30 transition">
                                        <td class="p-4">
                                            <div class="font-extrabold text-slate-900">{{ $loan->item->name }}</div>
                                            @if(isset($loan->quantity))
                                                <span class="text-xs text-slate-500">Jumlah: <strong>{{ $loan->quantity }} unit</strong></span>
                                            @endif
                                        </td>
                                        <td class="p-4 text-xs font-semibold text-slate-700">
                                            🗓️ {{ $loan->start_date }} s/d {{ $loan->end_date }}
                                        </td>
                                        <td class="p-4 font-extrabold text-slate-900">
                                            Rp {{ number_format($loan->total_price, 0, ',', '.') }}
                                        </td>
                                        <td class="p-4">
                                            <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold capitalize {{ $badgeStyle }}">
                                                {{ str_replace('_', ' ', $loan->status) }}
                                            </span>
                                        </td>
                                        <td class="p-4">
                                            <a href="{{ route('items.show', $loan->item) }}" class="text-xs font-extrabold text-indigo-600 hover:text-indigo-800 hover:underline">
                                                Lihat Barang →
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Bagian 2: Riwayat Barang Milik Saya yang Disewa Orang -->
            <div x-show="activeTab === 'semua' || activeTab === 'masuk'" x-transition class="bg-white/95 backdrop-blur-xl p-6 sm:p-8 rounded-3xl shadow-lg shadow-slate-900/5 border border-slate-200/80">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6">
                    <div>
                        <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 flex items-center gap-2">
                            <span>💰</span> Riwayat Barang Milik Saya yang Disewa
                            <span class="text-xs font-extrabold bg-fuchsia-100 text-fuchsia-700 px-2.5 py-0.5 rounded-full">{{ $incomingLoans->count() }}</span>
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">Daftar transaksi penyewaan yang masuk untuk barang-barang milikmu</p>
                    </div>
                </div>

                @if($incomingLoans->isEmpty())
                    <div class="bg-slate-50 border border-dashed border-slate-200 rounded-2xl p-10 text-center">
                        <span class="text-4xl block mb-2">📭</span>
                        <h4 class="font-extrabold text-slate-800 text-sm">Belum ada yang menyewa barangmu</h4>
                        <p class="text-xs text-slate-500 mt-1">Jika ada pengguna lain yang menyewa produkmu, riwayat transaksinya akan muncul di sini.</p>
                    </div>
                @else
                    <div class="overflow-x-auto rounded-2xl border border-slate-200/80">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-900 text-slate-200 text-xs uppercase tracking-wider">
                                <tr>
                                    <th class="p-4">Penyewa</th>
                                    <th class="p-4">Barang Disewa</th>
                                    <th class="p-4">Jadwal & Pengiriman</th>
                                    <th class="p-4">Estimasi Pendapatan (Bersih)</th>
                                    <th class="p-4">Status</th>
                                    <th class="p-4">Kontak</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach($incomingLoans as $loan)
                                    @php
                                        $badgeStyle = match($loan->status) {
                                            'selesai' => 'bg-emerald-100 text-emerald-800',
                                            'ditolak' => 'bg-rose-100 text-rose-800',
                                            'sedang_disewa' => 'bg-indigo-100 text-indigo-800',
                                            'disetujui' => 'bg-blue-100 text-blue-800',
                                            default => 'bg-amber-100 text-amber-800',
                                        };
                                        $adminCommission = $loan->admin_fee ?? (int) round(($loan->base_price ?? 0) * 0.07);
                                        $ownerIncome = max(0, ($loan->total_price ?? 0) - $adminCommission);
                                    @endphp
                                    <tr class="hover:bg-fuchsia-50/30 transition">
                                        <td class="p-4">
                                            <div class="flex items-center gap-2.5">
                                                <span class="w-8 h-8 rounded-full bg-fuchsia-100 text-fuchsia-700 font-extrabold text-xs flex items-center justify-center uppercase">
                                                    {{ substr($loan->user->name ?? 'U', 0, 1) }}
                                                </span>
                                                <div>
                                                    <p class="font-extrabold text-slate-900 text-xs sm:text-sm">{{ $loan->user->name ?? 'Pengguna' }}</p>
                                                    <p class="text-[11px] text-slate-400">{{ $loan->user->phone ?? $loan->user->email }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-4">
                                            <div class="font-extrabold text-slate-900">{{ $loan->item->name }}</div>
                                            @if(isset($loan->quantity))
                                                <span class="text-xs text-slate-500">Jumlah: <strong>{{ $loan->quantity }} unit</strong></span>
                                            @endif
                                        </td>
                                        <td class="p-4 text-xs">
                                            <div class="font-semibold text-slate-700">🗓️ {{ $loan->start_date }} s/d {{ $loan->end_date }}</div>
                                            @if(isset($loan->delivery_method))
                                                <div class="text-slate-500 capitalize mt-0.5">
                                                    🚚 {{ str_replace('_', ' ', $loan->delivery_method) }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="p-4">
                                            <div class="font-extrabold text-emerald-700">
                                                Rp {{ number_format($ownerIncome, 0, ',', '.') }}
                                            </div>
                                            <span class="text-[10px] text-slate-400">Potongan komisi 7%: Rp {{ number_format($adminCommission, 0, ',', '.') }}</span>
                                        </td>
                                        <td class="p-4">
                                            <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold capitalize {{ $badgeStyle }}">
                                                {{ str_replace('_', ' ', $loan->status) }}
                                            </span>
                                        </td>
                                        <td class="p-4">
                                            @if(Route::has('chat.index') && $loan->user)
                                                <a href="{{ route('chat.index', ['user_id' => $loan->user->id]) }}" class="text-xs font-extrabold text-indigo-600 hover:text-indigo-800 hover:underline">
                                                    💬 Chat Penyewa →
                                                </a>
                                            @else
                                                <a href="{{ route('items.show', $loan->item) }}" class="text-xs font-extrabold text-slate-600 hover:underline">
                                                    Detail →
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Bagian 3: Barang Milik Saya yang Disewakan -->
            <div x-show="activeTab === 'semua' || activeTab === 'etalase'" x-transition class="bg-white/95 backdrop-blur-xl p-6 sm:p-8 rounded-3xl shadow-lg shadow-slate-900/5 border border-slate-200/80">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                    <div>
                        <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 flex items-center gap-2">
                            <span>📦</span> Barang Milik Saya yang Disewakan
                            <span class="text-xs font-extrabold bg-emerald-100 text-emerald-700 px-2.5 py-0.5 rounded-full">{{ $myItems->count() }}</span>
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">Kelola daftar barang pribadimu serta promosikan barang agar tampil paling atas</p>
                    </div>
                    <a href="{{ route('user.items.create') }}" class="self-start sm:self-auto px-4 py-2 rounded-xl text-xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-600 hover:text-white transition">
                        + Tambah Barang Baru
                    </a>
                </div>

                @if($myItems->isEmpty())
                    <div class="bg-slate-50 border border-dashed border-slate-200 rounded-2xl p-10 text-center">
                        <span class="text-4xl block mb-2">💸</span>
                        <h4 class="font-extrabold text-slate-800 text-sm">Punya barang nganggur di rumah?</h4>
                        <p class="text-xs text-slate-500 mt-1 mb-4">Sewakan kamera, alat camping, atau kebaya wisuda kamu di Rentara dan dapatkan penghasilan tambahan!</p>
                        <a href="{{ route('user.items.create') }}" class="inline-flex items-center px-5 py-2.5 rounded-full text-xs font-extrabold bg-emerald-600 text-white hover:bg-emerald-700 shadow-sm transition">
                            + Mulai Sewakan Barang
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach($myItems as $item)
                            <div class="border {{ $item->isPromoted() ? 'border-amber-400 ring-2 ring-amber-400/20' : 'border-slate-200/80' }} bg-slate-50/50 rounded-3xl overflow-hidden flex flex-col justify-between hover:shadow-md hover:border-indigo-200 transition">
                                <div>
                                    <div class="h-40 bg-slate-200 relative overflow-hidden">
                                        @if($item->image)
                                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-3xl">📦</div>
                                        @endif
                                        <span class="absolute top-3 right-3 px-3 py-1 rounded-full text-[11px] font-extrabold capitalize shadow-sm
                                            {{ $item->status === 'tersedia' ? 'bg-emerald-500 text-white' :
                                               ($item->status === 'ditolak' ? 'bg-rose-500 text-white' : 'bg-amber-400 text-slate-900') }}">
                                            {{ str_replace('_', ' ', $item->status) }}
                                        </span>
                                    </div>
                                    <div class="p-5">
                                        <span class="text-[11px] font-extrabold text-indigo-600 bg-indigo-50 px-2.5 py-0.5 rounded-lg uppercase">
                                            {{ $item->category->name }}
                                        </span>
                                        <h4 class="font-extrabold text-slate-900 text-base mt-2">{{ $item->name }}</h4>
                                        <p class="text-sm font-extrabold text-emerald-700 mt-1">
                                            Rp {{ number_format($item->price_per_day, 0, ',', '.') }} <span class="text-xs font-normal text-slate-500">/ hari</span>
                                        </p>
                                        @if(isset($item->stock))
                                            <p class="text-xs text-slate-500 mt-1">Stok tersedia: <strong>{{ $item->stock }} unit</strong></p>
                                        @endif
                                    </div>
                                </div>

                                <div class="px-5 pb-5 pt-3 border-t border-slate-200/70 space-y-2.5 bg-white">
                                    <!-- Fitur Ads / Promosi Barang (Rp 10.000 / 7 Hari) -->
                                    @if($item->status === 'tersedia')
                                        @if($item->isPromoted())
                                            <div class="bg-amber-50 border border-amber-200 text-amber-800 px-3 py-2 rounded-xl text-[11px] font-extrabold flex items-center justify-between">
                                                <span>⭐ Sedang Dipromosikan</span>
                                                <span>s/d {{ $item->promoted_until->format('d M Y') }}</span>
                                            </div>
                                        @elseif($item->promotion_status === 'menunggu')
                                            <div class="bg-indigo-50 border border-indigo-200 text-indigo-700 px-3 py-2 rounded-xl text-[11px] font-bold text-center">
                                                ⏳ Pembayaran Iklan Sedang Diverifikasi Admin
                                            </div>
                                        @else
                                            <div x-data="{ openPromo: false }">
                                                <button type="button" @click="openPromo = !openPromo"
                                                        class="w-full bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-white text-xs font-extrabold py-2 px-3 rounded-xl shadow-sm transition">
                                                    🚀 Promosikan Barang (Rp 10.000 / 7 Hari)
                                                </button>

                                                <form x-show="openPromo" x-transition action="{{ route('user.items.promote', $item) }}" method="POST" enctype="multipart/form-data"
                                                      class="mt-2.5 p-3 bg-amber-50/80 border border-amber-200 rounded-2xl space-y-2 text-xs">
                                                    @csrf
                                                    <p class="font-extrabold text-amber-950">Tampil Paling Atas Selama 7 Hari!</p>
                                                    <p class="text-[11px] text-amber-800">Transfer <strong>Rp 10.000</strong> via QRIS/BCA <strong>7123-4567-8900</strong> a.n. Admin Rentara, lalu unggah buktinya:</p>
                                                    <input type="file" name="promotion_proof" accept="image/*" required
                                                           class="block w-full text-[11px] text-slate-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-full file:border-0 file:text-[11px] file:font-bold file:bg-amber-600 file:text-white">
                                                    <button type="submit" class="w-full bg-slate-900 text-white font-extrabold py-2 rounded-xl hover:bg-indigo-600 transition">
                                                        Kirim Bukti Pembayaran Iklan
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    @endif

                                    <div class="flex items-center justify-between gap-2 pt-1">
                                        <a href="{{ route('user.items.edit', $item) }}" class="bg-indigo-50 hover:bg-indigo-600 text-indigo-700 hover:text-white text-xs font-extrabold px-3.5 py-1.5 rounded-xl transition">
                                            ✏️ Edit Barang
                                        </a>
                                        <form action="{{ route('user.items.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus barang ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-rose-100 hover:bg-rose-600 text-rose-700 hover:text-white text-xs font-extrabold px-3.5 py-1.5 rounded-xl transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>