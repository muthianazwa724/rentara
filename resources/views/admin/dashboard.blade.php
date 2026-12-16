@php
    $escalatedUsers = collect();
    if (Auth::check() && Auth::user()->role === 'admin' && class_exists(\App\Models\Message::class)) {
        $adminId = Auth::id();
        $csSenderIds = \App\Models\Message::where('is_cs', true)
            ->where('sender_id', '!=', $adminId)
            ->distinct()
            ->pluck('sender_id');

        $waitingIds = [];
        foreach ($csSenderIds as $uid) {
            $lastAdminReply = \App\Models\Message::where('is_cs', true)
                ->where('sender_id', $adminId)
                ->where('receiver_id', $uid)
                ->orderByDesc('id')
                ->first();

            if ($lastAdminReply && str_contains($lastAdminReply->message, 'Admin CS Manusia')) {
                $waitingIds[] = $uid;
            }
        }

        if (!empty($waitingIds)) {
            $escalatedUsers = \App\Models\User::whereIn('id', $waitingIds)->get();
        }
    }
@endphp

<x-app-layout>
    <div x-data="{ activeTab: 'semua' }" class="pb-16">

        <!-- Hero Command Center Header -->
        <div class="relative overflow-hidden bg-slate-950 text-white pt-10 pb-20">
            <div class="absolute -top-24 -left-16 w-72 h-72 bg-indigo-600/35 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute top-0 right-0 w-72 h-72 bg-fuchsia-600/25 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <span class="inline-flex items-center gap-2 bg-white/10 border border-white/15 text-indigo-200 text-xs font-bold px-3.5 py-1 rounded-full mb-3">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                        Rentara Admin Command Center
                    </span>
                    <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight">
                        Panel Persetujuan & Kontrol 🛡️
                    </h1>
                    <p class="text-slate-300 text-xs sm:text-sm mt-1">
                        Kelola promo event, validasi KTP pengguna, kurasi barang & iklan promosi, hingga pantau transaksi & rekening pencairan pemilik dalam satu layar.
                    </p>
                </div>

                <div class="flex items-center gap-2.5">
                    @if(Route::has('chat.index'))
                        <a href="{{ route('chat.index', ['tab' => 'cs']) }}"
                           class="px-4 py-2.5 rounded-2xl text-xs font-extrabold transition flex items-center gap-2 {{ $escalatedUsers->isNotEmpty() ? 'bg-rose-600 hover:bg-rose-500 text-white shadow-lg shadow-rose-600/30 animate-pulse' : 'bg-white/10 hover:bg-white/20 border border-white/15 backdrop-blur-md text-white' }}">
                            <span>🎧</span>
                            <span>Buka Inbox CS</span>
                            @if($escalatedUsers->isNotEmpty())
                                <span class="bg-white text-rose-700 text-[11px] font-black px-2 py-0.5 rounded-full">
                                    {{ $escalatedUsers->count() }}
                                </span>
                            @endif
                        </a>
                    @endif
                    <a href="{{ route('home') }}" class="px-4 py-2.5 rounded-2xl text-xs font-extrabold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-500/30 transition">
                        ✨ Lihat Katalog
                    </a>
                </div>
            </div>
        </div>

        <!-- 4 Kartu Statistik Interaktif -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-10">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <button type="button" @click="activeTab = activeTab === 'transaksi' ? 'semua' : 'transaksi'"
                        :class="activeTab === 'transaksi' ? 'ring-2 ring-indigo-600 bg-white' : 'bg-white/95 hover:-translate-y-1'"
                        class="text-left backdrop-blur-xl p-5 rounded-3xl shadow-xl shadow-slate-900/5 border border-slate-200/80 transition-all">
                    <div class="flex items-center justify-between">
                        <span class="w-10 h-10 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-lg">📦</span>
                        <span class="text-[11px] font-extrabold text-indigo-600 bg-indigo-50 px-2.5 py-0.5 rounded-full">Transaksi</span>
                    </div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-3">{{ $pendingLoans->count() }}</p>
                    <p class="text-xs font-semibold text-slate-500 mt-0.5">Penyewaan Aktif</p>
                </button>

                <button type="button" @click="activeTab = activeTab === 'ktp' ? 'semua' : 'ktp'"
                        :class="activeTab === 'ktp' ? 'ring-2 ring-amber-500 bg-white' : 'bg-white/95 hover:-translate-y-1'"
                        class="text-left backdrop-blur-xl p-5 rounded-3xl shadow-xl shadow-slate-900/5 border border-slate-200/80 transition-all">
                    <div class="flex items-center justify-between">
                        <span class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-lg">🪪</span>
                        <span class="text-[11px] font-extrabold text-amber-700 bg-amber-50 px-2.5 py-0.5 rounded-full">Antrean KTP</span>
                    </div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-3">{{ $usersToVerify->count() }}</p>
                    <p class="text-xs font-semibold text-slate-500 mt-0.5">Menunggu Verifikasi</p>
                </button>

                <button type="button" @click="activeTab = activeTab === 'barang' ? 'semua' : 'barang'"
                        :class="activeTab === 'barang' ? 'ring-2 ring-emerald-500 bg-white' : 'bg-white/95 hover:-translate-y-1'"
                        class="text-left backdrop-blur-xl p-5 rounded-3xl shadow-xl shadow-slate-900/5 border border-slate-200/80 transition-all">
                    <div class="flex items-center justify-between">
                        <span class="w-10 h-10 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-lg">✨</span>
                        <span class="text-[11px] font-extrabold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full">Barang & Ads</span>
                    </div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-3">{{ $pendingItems->count() + $pendingPromotions->count() }}</p>
                    <p class="text-xs font-semibold text-slate-500 mt-0.5">Kurasi Barang & Iklan</p>
                </button>

                <button type="button" @click="activeTab = activeTab === 'event' ? 'semua' : 'event'"
                        :class="activeTab === 'event' ? 'ring-2 ring-fuchsia-500 bg-white' : 'bg-white/95 hover:-translate-y-1'"
                        class="text-left backdrop-blur-xl p-5 rounded-3xl shadow-xl shadow-slate-900/5 border border-slate-200/80 transition-all">
                    <div class="flex items-center justify-between">
                        <span class="w-10 h-10 rounded-2xl bg-fuchsia-100 text-fuchsia-600 flex items-center justify-center text-lg">🎟️</span>
                        <span class="text-[11px] font-extrabold text-fuchsia-700 bg-fuchsia-50 px-2.5 py-0.5 rounded-full">Promo Event</span>
                    </div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-3">{{ $events->count() }}</p>
                    <p class="text-xs font-semibold text-slate-500 mt-0.5">Diskon Aktif</p>
                </button>
            </div>

            <!-- Bar Filter Cepat -->
            <div class="flex items-center gap-2 overflow-x-auto pt-6 pb-2">
                <button type="button" @click="activeTab = 'semua'"
                        :class="activeTab === 'semua' ? 'bg-slate-900 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:border-indigo-300'"
                        class="shrink-0 px-4 py-2 rounded-full text-xs font-extrabold transition">
                    🌐 Tampilkan Semua
                </button>
                <button type="button" @click="activeTab = 'transaksi'"
                        :class="activeTab === 'transaksi' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:border-indigo-300'"
                        class="shrink-0 px-4 py-2 rounded-full text-xs font-extrabold transition">
                    📦 Transaksi Sewa ({{ $pendingLoans->count() }})
                </button>
                <button type="button" @click="activeTab = 'ktp'"
                        :class="activeTab === 'ktp' ? 'bg-amber-500 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:border-amber-300'"
                        class="shrink-0 px-4 py-2 rounded-full text-xs font-extrabold transition">
                    🪪 Verifikasi KTP ({{ $usersToVerify->count() }})
                </button>
                <button type="button" @click="activeTab = 'barang'"
                        :class="activeTab === 'barang' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:border-emerald-300'"
                        class="shrink-0 px-4 py-2 rounded-full text-xs font-extrabold transition">
                    ✨ Barang & Ads ({{ $pendingItems->count() + $pendingPromotions->count() }})
                </button>
                <button type="button" @click="activeTab = 'event'"
                        :class="activeTab === 'event' ? 'bg-fuchsia-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:border-fuchsia-300'"
                        class="shrink-0 px-4 py-2 rounded-full text-xs font-extrabold transition">
                    🎟️ Diskon Event ({{ $events->count() }})
                </button>
                <button type="button" @click="activeTab = 'katalog'"
                        :class="activeTab === 'katalog' ? 'bg-slate-800 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:border-slate-400'"
                        class="shrink-0 px-4 py-2 rounded-full text-xs font-extrabold transition">
                    🗂️ Semua Katalog ({{ $allItems->count() }})
                </button>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 space-y-8">

            <!-- Banner Notifikasi Eskalasi CS Manusia -->
            @if($escalatedUsers->isNotEmpty() && Route::has('chat.index'))
                <div class="bg-gradient-to-r from-rose-600 via-rose-500 to-amber-500 text-white p-5 rounded-3xl shadow-xl shadow-rose-500/20 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-start sm:items-center gap-3.5">
                        <div class="w-11 h-11 shrink-0 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center text-xl animate-bounce">
                            🚨
                        </div>
                        <div>
                            <p class="font-extrabold text-sm sm:text-base">
                                {{ $escalatedUsers->count() }} Percakapan CS Dialihkan ke Admin Manusia!
                            </p>
                            <p class="text-xs text-rose-100 mt-0.5">
                                Asisten AI telah meneruskan chat dari <strong>{{ $escalatedUsers->pluck('name')->join(', ') }}</strong> karena membutuhkan penanganan langsung Admin.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        @foreach($escalatedUsers as $escUser)
                            <a href="{{ route('chat.index', ['tab' => 'cs', 'user_id' => $escUser->id]) }}"
                               class="px-4 py-2 rounded-xl bg-white text-rose-700 hover:bg-rose-50 text-xs font-extrabold shadow-sm transition">
                                💬 Balas {{ $escUser->name }} →
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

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

            <!-- 1. Transaksi Penyewaan Aktif -->
            <div x-show="activeTab === 'semua' || activeTab === 'transaksi'" x-transition class="bg-white/95 backdrop-blur-xl p-6 sm:p-8 rounded-3xl shadow-lg shadow-slate-900/5 border border-slate-200/80">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6">
                    <div>
                        <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 flex items-center gap-2">
                            <span>📦</span> Transaksi Penyewaan Aktif
                            <span class="text-xs font-extrabold bg-indigo-100 text-indigo-700 px-2.5 py-0.5 rounded-full">{{ $pendingLoans->count() }}</span>
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">Verifikasi bukti bayar, cek rekening penyedia barang untuk transfer dana sewa (setelah potongan komisi 7%), dan selesaikan transaksi</p>
                    </div>
                </div>

                @if($pendingLoans->isEmpty())
                    <div class="bg-slate-50 border border-dashed border-slate-200 rounded-2xl p-8 text-center">
                        <span class="text-3xl block mb-2">📭</span>
                        <p class="text-sm font-bold text-slate-700">Belum ada transaksi penyewaan aktif</p>
                        <p class="text-xs text-slate-400 mt-0.5">Pengajuan sewa baru dari pengguna akan langsung muncul di sini.</p>
                    </div>
                @else
                    <div class="overflow-x-auto rounded-2xl border border-slate-200/80">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-900 text-slate-200 text-xs uppercase tracking-wider">
                                <tr>
                                    <th class="p-4">Penyewa</th>
                                    <th class="p-4">Barang & Rekening Penyedia</th>
                                    <th class="p-4">Jadwal & Pengiriman</th>
                                    <th class="p-4">Total & Bukti Bayar</th>
                                    <th class="p-4">Status</th>
                                    <th class="p-4">Aksi Admin</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach($pendingLoans as $loan)
                                    @php
                                        $owner = $loan->item->owner ?? null;
                                        $adminCommission = $loan->admin_fee ?? (int) round(($loan->base_price ?? 0) * 0.07);
                                        $ownerPayout = max(0, ($loan->total_price ?? 0) - $adminCommission);
                                    @endphp
                                    <tr class="hover:bg-indigo-50/30 transition">
                                        <td class="p-4">
                                            <div class="flex items-center gap-2.5">
                                                <span class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 font-extrabold text-xs flex items-center justify-center uppercase">
                                                    {{ substr($loan->user->name, 0, 1) }}
                                                </span>
                                                <div>
                                                    <p class="font-extrabold text-slate-900 text-xs sm:text-sm">{{ $loan->user->name }}</p>
                                                    <p class="text-[11px] text-slate-400">{{ $loan->user->email }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-4">
                                            <div class="font-extrabold text-slate-900">
                                                {{ $loan->item->name }}
                                                <span class="ml-1 text-xs font-bold bg-slate-100 text-slate-700 px-2 py-0.5 rounded-full">{{ $loan->quantity }} unit</span>
                                            </div>
                                            <div class="text-xs text-slate-500 mt-1">
                                                Penyedia: <strong class="text-slate-800">{{ $owner->name ?? 'Rentara Official' }}</strong>
                                                @if($owner && $owner->phone)
                                                    <span class="text-slate-400">({{ $owner->phone }})</span>
                                                @endif
                                            </div>

                                            <!-- Kartu Rekening Penyedia Barang -->
                                            @if($owner && ($owner->bank_account_number || $owner->bank_name))
                                                <div class="mt-2 p-2.5 rounded-xl bg-indigo-50/90 border border-indigo-200 text-xs space-y-1 max-w-xs">
                                                    <div class="flex items-center justify-between gap-2">
                                                        <span class="font-extrabold text-indigo-900">
                                                            🏦 {{ strtoupper($owner->bank_name ?? 'BANK') }}: <span class="select-all">{{ $owner->bank_account_number }}</span>
                                                        </span>
                                                        <button type="button"
                                                                onclick="navigator.clipboard.writeText('{{ $owner->bank_account_number }}'); this.innerText='Tersalin!'; setTimeout(() => this.innerText='Salin', 1500);"
                                                                class="text-[10px] font-extrabold bg-white text-indigo-700 border border-indigo-200 px-2 py-0.5 rounded-md hover:bg-indigo-600 hover:text-white transition">
                                                            Salin
                                                        </button>
                                                    </div>
                                                    <p class="text-[11px] text-indigo-700">
                                                        a.n. <strong>{{ $owner->bank_account_name ?? $owner->name }}</strong>
                                                    </p>
                                                    <p class="text-[11px] font-bold text-emerald-700 pt-0.5 border-t border-indigo-200/60">
                                                        💸 Hak Penyedia: Rp {{ number_format($ownerPayout, 0, ',', '.') }}
                                                        <span class="block text-[10px] font-normal text-slate-500">(Komisi Rentara 7%: Rp {{ number_format($adminCommission, 0, ',', '.') }})</span>
                                                    </p>
                                                </div>
                                            @else
                                                <div class="mt-2 px-2.5 py-1.5 rounded-xl bg-amber-50 border border-amber-200 text-[11px] font-semibold text-amber-800 inline-block">
                                                    ⚠️ Penyedia belum mengisi nomor rekening
                                                </div>
                                            @endif
                                        </td>
                                        <td class="p-4 text-xs">
                                            <div class="font-bold text-slate-800">🗓️ {{ $loan->start_date }} s/d {{ $loan->end_date }}</div>
                                            <div class="text-slate-500 capitalize mt-1">
                                                🚚 {{ str_replace('_', ' ', $loan->delivery_method) }}
                                                @if($loan->delivery_method === 'diantar')
                                                    <span class="font-semibold text-indigo-600">({{ $loan->distance_km }} km • Rp {{ number_format($loan->shipping_cost, 0, ',', '.') }})</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="p-4 text-xs">
                                            <div class="font-extrabold text-sm text-slate-900">Rp {{ number_format($loan->total_price, 0, ',', '.') }}</div>
                                            <span class="inline-block uppercase text-[10px] font-extrabold bg-slate-100 text-indigo-700 px-2 py-0.5 rounded mt-1">
                                                {{ $loan->payment_method }}
                                            </span>
                                            @if($loan->payment_proof)
                                                <a href="{{ route('private.file', ['path' => $loan->payment_proof]) }}" target="_blank" class="block mt-1.5 text-indigo-600 font-bold hover:underline">
                                                    🧾 Lihat Bukti Bayar ↗
                                                </a>
                                            @endif
                                        </td>
                                        <td class="p-4">
                                            @php
                                                $statusBadge = match($loan->status) {
                                                    'menunggu_persetujuan' => 'bg-amber-100 text-amber-800',
                                                    'disetujui' => 'bg-blue-100 text-blue-800',
                                                    'sedang_disewa' => 'bg-indigo-100 text-indigo-800',
                                                    'selesai' => 'bg-emerald-100 text-emerald-800',
                                                    default => 'bg-rose-100 text-rose-800',
                                                };
                                            @endphp
                                            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-extrabold capitalize {{ $statusBadge }}">
                                                {{ str_replace('_', ' ', $loan->status) }}
                                            </span>
                                        </td>
                                        <td class="p-4">
                                            <div class="flex flex-wrap gap-2">
                                                @if($loan->status === 'menunggu_persetujuan')
                                                    <form action="{{ route('admin.update.loan', $loan) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status" value="disetujui">
                                                        <button class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3.5 py-2 rounded-xl shadow-sm transition">
                                                            ✔ Setujui
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('admin.update.loan', $loan) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status" value="ditolak">
                                                        <button class="bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold px-3.5 py-2 rounded-xl shadow-sm transition">
                                                            ✕ Tolak
                                                        </button>
                                                    </form>
                                                @elseif($loan->status === 'disetujui')
                                                    <form action="{{ route('admin.update.loan', $loan) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status" value="sedang_disewa">
                                                        <button class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-3.5 py-2 rounded-xl shadow-sm transition">
                                                            🤝 Barang Diserahkan
                                                        </button>
                                                    </form>
                                                @elseif($loan->status === 'sedang_disewa')
                                                    <form action="{{ route('admin.update.loan', $loan) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status" value="selesai">
                                                        <button class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-3.5 py-2 rounded-xl shadow-sm transition">
                                                            🏁 Selesai & Kembalikan
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- 2. Verifikasi Identitas (KTP) -->
            <div x-show="activeTab === 'semua' || activeTab === 'ktp'" x-transition class="bg-white/95 backdrop-blur-xl p-6 sm:p-8 rounded-3xl shadow-lg shadow-slate-900/5 border border-slate-200/80">
                <div class="mb-5">
                    <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 flex items-center gap-2">
                        <span>🪪</span> Verifikasi Identitas (KTP)
                        <span class="text-xs font-extrabold bg-amber-100 text-amber-800 px-2.5 py-0.5 rounded-full">{{ $usersToVerify->count() }}</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Periksa kesesuaian nama, foto KTP, dan swafoto pengguna sebelum menyetujui akun</p>
                </div>

                @if($usersToVerify->isEmpty())
                    <div class="bg-slate-50 border border-dashed border-slate-200 rounded-2xl p-7 text-center">
                        <p class="text-sm font-bold text-slate-700">🎉 Semua pengajuan KTP sudah selesai diperiksa!</p>
                        <p class="text-xs text-slate-400 mt-0.5">Tidak ada antrean verifikasi identitas saat ini.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($usersToVerify as $u)
                            <div class="border border-slate-200/80 bg-slate-50/60 rounded-2xl p-5 flex flex-col justify-between gap-4 hover:border-amber-300 transition">
                                <div>
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-extrabold text-slate-900">{{ $u->name }}</p>
                                        <span class="text-[11px] font-bold bg-amber-100 text-amber-800 px-2.5 py-0.5 rounded-full">Menunggu</span>
                                    </div>
                                    <p class="text-xs text-slate-500">{{ $u->email }}</p>

                                    <div class="mt-3 p-3 bg-white rounded-xl border border-slate-200/70 text-xs space-y-1">
                                        <p class="text-slate-600">Nama di KTP: <strong class="text-slate-900">{{ $u->ktp_name ?? '-' }}</strong></p>
                                        <p class="text-slate-600">No. WhatsApp: <strong class="text-slate-900">{{ $u->phone ?? '-' }}</strong></p>
                                    </div>

                                    <div class="flex flex-wrap gap-2 mt-3 text-xs">
                                        @if($u->ktp_photo)
                                            <a href="{{ route('private.file', ['path' => $u->ktp_photo]) }}" target="_blank" class="px-3 py-1.5 rounded-xl bg-indigo-50 text-indigo-700 font-bold hover:bg-indigo-100 transition">
                                                🪪 Lihat Foto KTP ↗
                                            </a>
                                        @endif
                                        @if($u->ktp_selfie)
                                            <a href="{{ route('private.file', ['path' => $u->ktp_selfie]) }}" target="_blank" class="px-3 py-1.5 rounded-xl bg-fuchsia-50 text-fuchsia-700 font-bold hover:bg-fuchsia-100 transition">
                                                🤳 Lihat Selfie KTP ↗
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                @if($u->ktp_status === 'menunggu')
                                    <div class="flex items-center gap-2 pt-3 border-t border-slate-200/70">
                                        <form action="{{ route('admin.verify.ktp', $u) }}" method="POST" class="flex-1">
                                            @csrf
                                            <input type="hidden" name="status" value="terverifikasi">
                                            <button class="w-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold py-2.5 rounded-xl shadow-sm transition">
                                                ✔ Setujui KTP
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.verify.ktp', $u) }}" method="POST" class="flex-1">
                                            @csrf
                                            <input type="hidden" name="status" value="ditolak">
                                            <button class="w-full bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold py-2.5 rounded-xl shadow-sm transition">
                                                ✕ Tolak
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- 3. Pengajuan Barang Sewaan Baru dari User -->
            <div x-show="activeTab === 'semua' || activeTab === 'barang'" x-transition class="bg-white/95 backdrop-blur-xl p-6 sm:p-8 rounded-3xl shadow-lg shadow-slate-900/5 border border-slate-200/80">
                <div class="mb-5">
                    <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 flex items-center gap-2">
                        <span>✨</span> Pengajuan Barang Sewaan Baru
                        <span class="text-xs font-extrabold bg-emerald-100 text-emerald-800 px-2.5 py-0.5 rounded-full">{{ $pendingItems->count() }}</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Kurasi kelayakan foto, harga sewa, stok, serta rekening penyedia barang sebelum ditayangkan</p>
                </div>

                @if($pendingItems->isEmpty())
                    <div class="bg-slate-50 border border-dashed border-slate-200 rounded-2xl p-7 text-center">
                        <p class="text-sm font-bold text-slate-700">Tidak ada barang baru yang menunggu persetujuan</p>
                        <p class="text-xs text-slate-400 mt-0.5">Barang yang diajukan pemilik akan muncul di sini sebelum tampil di katalog publik.</p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($pendingItems as $item)
                            <div class="border border-slate-200/80 bg-slate-50/50 rounded-2xl p-5 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 hover:border-emerald-300 transition">
                                <div class="flex gap-4 items-center">
                                    @if($item->image)
                                        <img src="{{ asset('storage/' . $item->image) }}" class="w-20 h-20 object-cover rounded-2xl shadow-sm border border-slate-200">
                                    @else
                                        <div class="w-20 h-20 rounded-2xl bg-slate-200 flex items-center justify-center text-2xl">📦</div>
                                    @endif
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <p class="font-extrabold text-slate-900 text-base">{{ $item->name }}</p>
                                            <span class="text-[11px] font-extrabold bg-indigo-50 text-indigo-700 px-2.5 py-0.5 rounded-lg">{{ $item->category->name }}</span>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-1">
                                            Penyedia: <strong class="text-slate-800">{{ $item->owner->name ?? 'Sistem' }}</strong> • Stok: <strong class="text-slate-800">{{ $item->stock }} unit</strong>
                                        </p>
                                        <p class="text-sm font-extrabold text-emerald-700 mt-1">
                                            Rp {{ number_format($item->price_per_day, 0, ',', '.') }} <span class="text-xs font-normal text-slate-500">/ hari</span>
                                        </p>
                                        @if($item->owner && ($item->owner->bank_account_number || $item->owner->bank_name))
                                            <p class="text-xs text-indigo-800 bg-indigo-50 border border-indigo-200 px-2.5 py-1 rounded-lg mt-1.5 inline-block">
                                                🏦 Rekening Penyedia: <strong>{{ strtoupper($item->owner->bank_name ?? 'BANK') }}</strong> {{ $item->owner->bank_account_number }} (a.n. {{ $item->owner->bank_account_name ?? $item->owner->name }})
                                            </p>
                                        @else
                                            <p class="text-xs text-amber-800 bg-amber-50 border border-amber-200 px-2.5 py-1 rounded-lg mt-1.5 inline-block">
                                                ⚠️ Rekening penyedia belum diisi
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex gap-2 w-full md:w-auto">
                                    <form action="{{ route('admin.approve.item', $item) }}" method="POST" class="flex-1 md:flex-initial">
                                        @csrf
                                        <input type="hidden" name="status" value="tersedia">
                                        <button class="w-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold px-4 py-2.5 rounded-xl shadow-sm transition">
                                            🚀 Setujui & Tayangkan
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.approve.item', $item) }}" method="POST" class="flex-1 md:flex-initial">
                                        @csrf
                                        <input type="hidden" name="status" value="ditolak">
                                        <button class="w-full bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold px-4 py-2.5 rounded-xl shadow-sm transition">
                                            ✕ Tolak
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- 3B. Pengajuan Iklan Promosi Barang (Ads Rp 10.000 / 7 Hari) -->
            <div x-show="activeTab === 'semua' || activeTab === 'barang'" x-transition class="bg-white/95 backdrop-blur-xl p-6 sm:p-8 rounded-3xl shadow-lg shadow-slate-900/5 border border-amber-200/80">
                <div class="mb-5">
                    <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 flex items-center gap-2">
                        <span>🚀</span> Pengajuan Iklan Promosi Barang (Ads)
                        <span class="text-xs font-extrabold bg-amber-100 text-amber-800 px-2.5 py-0.5 rounded-full">{{ $pendingPromotions->count() }}</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Verifikasi pembayaran iklan Rp 10.000 untuk menayangkan barang di posisi teratas selama 7 hari</p>
                </div>

                @if($pendingPromotions->isEmpty())
                    <div class="bg-slate-50 border border-dashed border-slate-200 rounded-2xl p-6 text-center">
                        <p class="text-sm font-bold text-slate-700">Belum ada pengajuan promosi iklan baru</p>
                        <p class="text-xs text-slate-400 mt-0.5">Jika penyedia barang mengajukan iklan promosi Rp 10.000 / 7 hari, bukti transfernya akan muncul di sini.</p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($pendingPromotions as $promoItem)
                            <div class="border border-amber-200 bg-amber-50/40 rounded-2xl p-5 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                                <div class="flex gap-4 items-center">
                                    @if($promoItem->image)
                                        <img src="{{ asset('storage/' . $promoItem->image) }}" class="w-16 h-16 object-cover rounded-2xl border border-slate-200">
                                    @else
                                        <div class="w-16 h-16 rounded-2xl bg-amber-100 flex items-center justify-center text-2xl">🚀</div>
                                    @endif
                                    <div>
                                        <p class="font-extrabold text-slate-900 text-base">{{ $promoItem->name }}</p>
                                        <p class="text-xs text-slate-600">Pemilik: <strong>{{ $promoItem->owner->name ?? '-' }}</strong> • Tarif Iklan: <strong class="text-amber-700">Rp 10.000 (7 Hari)</strong></p>
                                        @if($promoItem->promotion_proof)
                                            <a href="{{ route('private.file', ['path' => $promoItem->promotion_proof]) }}" target="_blank" class="inline-block mt-1.5 text-xs font-extrabold text-indigo-600 hover:underline">
                                                🧾 Lihat Bukti Transfer Iklan ↗
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex gap-2 w-full md:w-auto">
                                    <form action="{{ route('admin.approve.promotion', $promoItem) }}" method="POST" class="flex-1 md:flex-initial">
                                        @csrf
                                        <input type="hidden" name="status" value="aktif">
                                        <button class="w-full bg-amber-500 hover:bg-amber-600 text-white text-xs font-extrabold px-4 py-2.5 rounded-xl shadow-sm transition">
                                            ⭐ Aktifkan Iklan 7 Hari
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.approve.promotion', $promoItem) }}" method="POST" class="flex-1 md:flex-initial">
                                        @csrf
                                        <input type="hidden" name="status" value="ditolak">
                                        <button class="w-full bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold px-4 py-2.5 rounded-xl shadow-sm transition">
                                            ✕ Tolak
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- 4. Kelola Diskon Event -->
            <div x-show="activeTab === 'semua' || activeTab === 'event'" x-transition class="bg-white/95 backdrop-blur-xl p-6 sm:p-8 rounded-3xl shadow-lg shadow-slate-900/5 border border-slate-200/80">
                <div class="mb-5">
                    <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 flex items-center gap-2">
                        <span>🎟️</span> Kelola Diskon Event
                        <span class="text-xs font-extrabold bg-fuchsia-100 text-fuchsia-800 px-2.5 py-0.5 rounded-full">{{ $events->count() }}</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Buat promo musiman (seperti Wisuda, Libur Semester, atau Weekend Sale) agar penyewa makin semangat</p>
                </div>

                <form action="{{ route('admin.events.store') }}" method="POST" class="bg-slate-50 p-4 rounded-2xl border border-slate-200/80 flex flex-col sm:flex-row gap-3 mb-6">
                    @csrf
                    <input type="text" name="name" placeholder="Nama Event (misal: Promo Wisuda Periode I)" required
                           class="flex-1 bg-white border-slate-200 rounded-xl text-sm font-medium focus:ring-indigo-500 focus:border-indigo-500">
                    <input type="number" name="discount_percent" min="1" max="100" placeholder="Diskon (%)" required
                           class="w-full sm:w-36 bg-white border-slate-200 rounded-xl text-sm font-bold text-indigo-700 focus:ring-indigo-500 focus:border-indigo-500">
                    <button type="submit" class="bg-gradient-to-r from-indigo-600 to-fuchsia-600 text-white text-xs sm:text-sm font-extrabold px-6 py-2.5 rounded-xl shadow-md shadow-indigo-500/20 hover:shadow-lg transition">
                        + Tambah Event
                    </button>
                </form>

                @if($events->isEmpty())
                    <p class="text-xs text-slate-500 text-center py-4">Belum ada diskon event yang aktif saat ini.</p>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($events as $event)
                            <div class="border border-fuchsia-200/70 bg-gradient-to-br from-indigo-50/70 via-white to-fuchsia-50/70 rounded-2xl p-4 flex items-center justify-between shadow-sm">
                                <div>
                                    <span class="inline-block text-[10px] font-extrabold uppercase tracking-wider bg-fuchsia-100 text-fuchsia-700 px-2 py-0.5 rounded-md mb-1">
                                        Promo Aktif
                                    </span>
                                    <p class="font-extrabold text-slate-900 text-sm">{{ $event->name }}</p>
                                    <p class="text-xs font-extrabold text-indigo-600 mt-0.5">Potongan {{ $event->discount_percent }}%</p>
                                </div>
                                <form action="{{ route('admin.events.destroy', $event) }}" method="POST" onsubmit="return confirm('Hapus diskon event ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-rose-100 hover:bg-rose-600 text-rose-700 hover:text-white text-xs font-extrabold px-3 py-2 rounded-xl transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- 5. Semua Barang Terdaftar -->
            <div x-show="activeTab === 'semua' || activeTab === 'katalog'" x-transition class="bg-white/95 backdrop-blur-xl p-6 sm:p-8 rounded-3xl shadow-lg shadow-slate-900/5 border border-slate-200/80">
                <div class="mb-5">
                    <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 flex items-center gap-2">
                        <span>🗂️</span> Semua Barang Terdaftar
                        <span class="text-xs font-extrabold bg-slate-100 text-slate-700 px-2.5 py-0.5 rounded-full">{{ $allItems->count() }}</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Daftar lengkap seluruh inventaris barang beserta rekening penyedianya</p>
                </div>

                @if($allItems->isEmpty())
                    <p class="text-sm text-slate-500 text-center py-6">Belum ada barang yang terdaftar.</p>
                @else
                    <div class="overflow-x-auto rounded-2xl border border-slate-200/80">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-900 text-slate-200 text-xs uppercase tracking-wider">
                                <tr>
                                    <th class="p-4">Nama Barang</th>
                                    <th class="p-4">Penyedia & Rekening</th>
                                    <th class="p-4">Kategori</th>
                                    <th class="p-4">Tarif/Hari</th>
                                    <th class="p-4">Stok</th>
                                    <th class="p-4">Status</th>
                                    <th class="p-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach($allItems as $item)
                                    <tr class="hover:bg-slate-50 transition">
                                        <td class="p-4 font-extrabold text-slate-900">
                                            {{ $item->name }}
                                            @if($item->isPromoted())
                                                <span class="block text-[10px] font-extrabold text-amber-700 bg-amber-100 px-2 py-0.5 rounded-full w-fit mt-1">
                                                    ⭐ Iklan Aktif s/d {{ $item->promoted_until->format('d M') }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="p-4">
                                            <p class="font-bold text-slate-800 text-xs">{{ $item->owner->name ?? 'Rentara Official' }}</p>
                                            @if($item->owner && ($item->owner->bank_account_number || $item->owner->bank_name))
                                                <p class="text-[11px] text-indigo-700 bg-indigo-50 border border-indigo-100 px-2 py-0.5 rounded-md mt-1 inline-block">
                                                    🏦 {{ strtoupper($item->owner->bank_name ?? 'BANK') }} {{ $item->owner->bank_account_number }} (a.n. {{ $item->owner->bank_account_name ?? $item->owner->name }})
                                                </p>
                                            @else
                                                <p class="text-[11px] text-slate-400 mt-0.5">Belum ada rekening</p>
                                            @endif
                                        </td>
                                        <td class="p-4">
                                            <span class="text-xs font-bold bg-indigo-50 text-indigo-700 px-2.5 py-1 rounded-lg">
                                                {{ $item->category->name }}
                                            </span>
                                        </td>
                                        <td class="p-4 font-bold text-slate-800">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}</td>
                                        <td class="p-4 font-semibold text-slate-700">{{ $item->stock }} unit</td>
                                        <td class="p-4">
                                            <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold capitalize {{ $item->status === 'tersedia' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                                {{ str_replace('_', ' ', $item->status) }}
                                            </span>
                                        </td>
                                        <td class="p-4">
                                            <form action="{{ route('admin.items.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus barang ini secara permanen?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-rose-100 hover:bg-rose-600 text-rose-700 hover:text-white text-xs font-extrabold px-3.5 py-1.5 rounded-xl transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>