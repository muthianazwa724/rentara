<x-app-layout>
    <div class="pb-10">

        <!-- Hero Header -->
        <div class="relative overflow-hidden bg-slate-950 text-white pt-7 pb-14">
            <div class="absolute -top-20 -left-16 w-72 h-72 bg-indigo-600/35 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute top-0 right-0 w-72 h-72 bg-fuchsia-600/25 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <span class="inline-flex items-center gap-2 bg-white/10 border border-white/15 text-indigo-200 text-xs font-bold px-3.5 py-1 rounded-full mb-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                        AI Smart Support & Direct Chat
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                        Pusat Pesan & Bantuan CS 💬
                    </h1>
                    <p class="text-slate-300 text-xs sm:text-sm mt-1">
                        Tanya detail barang ke pemilik atau konsultasi instan dengan Asisten AI & CS Rentara.
                    </p>
                </div>

                <!-- Tab Switcher Modern -->
                <div class="inline-flex flex-wrap p-1.5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 self-start sm:self-center gap-1">
                    <a href="{{ route('chat.index', ['tab' => 'user']) }}"
                       class="px-4 py-2 rounded-xl text-xs font-extrabold transition-all {{ $tab === 'user' ? 'bg-white text-slate-900 shadow-md' : 'text-slate-200 hover:text-white' }}">
                        💬 Chat Penyewa & Pemilik
                    </a>
                    <a href="{{ route('chat.index', ['tab' => 'cs']) }}"
                       class="px-4 py-2 rounded-xl text-xs font-extrabold transition-all {{ $tab === 'cs' ? 'bg-gradient-to-r from-indigo-500 to-fuchsia-500 text-white shadow-md' : 'text-slate-200 hover:text-white' }}">
                        🤖 Customer Service (AI & Admin)
                    </a>
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('chat.index', ['tab' => 'knowledge']) }}"
                           class="px-4 py-2 rounded-xl text-xs font-extrabold transition-all {{ $tab === 'knowledge' ? 'bg-gradient-to-r from-emerald-500 to-teal-500 text-white shadow-md' : 'text-slate-200 hover:text-white' }}">
                            🧠 Knowledge Base AI ({{ isset($faqs) ? $faqs->count() : 0 }})
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">

            @if(session('success'))
                <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-3.5 rounded-2xl text-xs sm:text-sm font-bold flex items-center gap-2.5 shadow-md">
                    <span>✅</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($tab === 'knowledge' && Auth::user()->role === 'admin')
                <!-- HALAMAN KELOLA DATABASE KNOWLEDGE BASE AI (KHUSUS ADMIN) -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                    <!-- Form Tambah Knowledge Baru (Kiri 5/12) -->
                    <div class="lg:col-span-5 bg-white/95 backdrop-blur-xl rounded-3xl shadow-xl shadow-slate-900/10 border border-slate-200/80 p-6 self-start">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-emerald-500 to-teal-500 text-white flex items-center justify-center text-lg shadow-sm">
                                🧠
                            </div>
                            <div>
                                <h2 class="font-extrabold text-slate-900 text-base">Tambah Referensi AI</h2>
                                <p class="text-xs text-slate-500">Data ini otomatis menjadi acuan jawaban CS AI</p>
                            </div>
                        </div>

                        <form action="{{ route('chat.faq.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-extrabold text-slate-700 mb-1">Kategori Topik</label>
                                <input type="text" name="category" required placeholder="Contoh: Verifikasi KTP, Denda, Ongkir"
                                       class="w-full bg-slate-50 border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-indigo-500 focus:border-indigo-500">
                            </div>

                            <div>
                                <label class="block text-xs font-extrabold text-slate-700 mb-1">Pertanyaan / Judul Panduan</label>
                                <input type="text" name="question" required placeholder="Contoh: Bagaimana jika barang rusak saat disewa?"
                                       class="w-full bg-slate-50 border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-indigo-500 focus:border-indigo-500">
                            </div>

                            <div>
                                <label class="block text-xs font-extrabold text-slate-700 mb-1">Jawaban Resmi (Referensi Utama AI)</label>
                                <textarea name="answer" rows="5" required placeholder="Tulis jawaban lengkap dan jelas yang harus disampaikan AI kepada pengguna..."
                                          class="w-full bg-slate-50 border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                            </div>

                            <div>
                                <label class="block text-xs font-extrabold text-slate-700 mb-1">Kata Kunci Pencarian (Opsional)</label>
                                <input type="text" name="keywords" placeholder="Contoh: rusak, ganti rugi, kerusakan, klaim"
                                       class="w-full bg-slate-50 border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-indigo-500 focus:border-indigo-500">
                            </div>

                            <button type="submit"
                                    class="w-full py-3 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-extrabold text-sm shadow-lg shadow-emerald-500/25 transition">
                                💾 Simpan ke Database AI
                            </button>
                        </form>
                    </div>

                    <!-- Daftar Knowledge Base Tersimpan (Kanan 7/12) -->
                    <div class="lg:col-span-7 bg-white/95 backdrop-blur-xl rounded-3xl shadow-xl shadow-slate-900/10 border border-slate-200/80 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h2 class="font-extrabold text-slate-900 text-base">📚 Daftar Pengetahuan AI Aktif</h2>
                                <p class="text-xs text-slate-500">Total {{ $faqs->count() }} data referensi yang dibaca AI saat menjawab user</p>
                            </div>
                        </div>

                        @if($faqs->isEmpty())
                            <div class="bg-slate-50 border border-dashed border-slate-200 rounded-2xl p-10 text-center">
                                <span class="text-3xl block mb-2">📭</span>
                                <p class="text-sm font-bold text-slate-700">Belum ada data Knowledge Base</p>
                                <p class="text-xs text-slate-400 mt-1">Tambahkan data di formulir sebelah kiri agar AI punya acuan jawaban resmi.</p>
                            </div>
                        @else
                            <div class="space-y-3.5 max-h-[540px] overflow-y-auto pr-1">
                                @foreach($faqs as $faq)
                                    <div x-data="{ editing: false }" class="border border-slate-200/80 bg-slate-50/60 hover:bg-white rounded-2xl p-4 transition">
                                        <!-- Mode Tampil -->
                                        <div x-show="!editing">
                                            <div class="flex items-start justify-between gap-2">
                                                <span class="inline-block text-[10px] font-extrabold uppercase tracking-wider bg-indigo-100 text-indigo-700 px-2.5 py-0.5 rounded-full">
                                                    {{ $faq->category }}
                                                </span>
                                                <div class="flex items-center gap-1.5 shrink-0">
                                                    <button type="button" @click="editing = true"
                                                            class="text-[11px] font-bold bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 px-2.5 py-1 rounded-lg transition">
                                                        ✏️ Edit
                                                    </button>
                                                    <form action="{{ route('chat.faq.destroy', $faq) }}" method="POST" onsubmit="return confirm('Hapus referensi pengetahuan ini dari database AI?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="text-[11px] font-bold bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 px-2.5 py-1 rounded-lg transition">
                                                            🗑️ Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>

                                            <h3 class="font-extrabold text-slate-900 text-sm mt-2">{{ $faq->question }}</h3>
                                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed whitespace-pre-line bg-white p-3 rounded-xl border border-slate-200/70">{{ $faq->answer }}</p>

                                            @if($faq->keywords)
                                                <p class="text-[11px] text-slate-400 mt-2">
                                                    🏷️ Kata kunci: <span class="text-slate-600 font-medium">{{ $faq->keywords }}</span>
                                                </p>
                                            @endif
                                        </div>

                                        <!-- Mode Edit Inline -->
                                        <form x-show="editing" x-cloak action="{{ route('chat.faq.update', $faq) }}" method="POST" class="space-y-3">
                                            @csrf
                                            @method('PUT')
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                                <div>
                                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Kategori</label>
                                                    <input type="text" name="category" value="{{ $faq->category }}" required
                                                           class="w-full bg-white border-slate-200 rounded-xl text-xs font-semibold">
                                                </div>
                                                <div>
                                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Kata Kunci</label>
                                                    <input type="text" name="keywords" value="{{ $faq->keywords }}"
                                                           class="w-full bg-white border-slate-200 rounded-xl text-xs">
                                                </div>
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Pertanyaan</label>
                                                <input type="text" name="question" value="{{ $faq->question }}" required
                                                       class="w-full bg-white border-slate-200 rounded-xl text-xs font-bold">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Jawaban Resmi AI</label>
                                                <textarea name="answer" rows="4" required
                                                          class="w-full bg-white border-slate-200 rounded-xl text-xs leading-relaxed">{{ $faq->answer }}</textarea>
                                            </div>
                                            <div class="flex items-center justify-end gap-2">
                                                <button type="button" @click="editing = false"
                                                        class="px-3 py-1.5 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold">
                                                    Batal
                                                </button>
                                                <button type="submit"
                                                        class="px-4 py-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold shadow-sm">
                                                    ✔ Simpan Perubahan
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                </div>
            @else
                <!-- CHAT CONTAINER (Tinggi Terkunci Pas di Layar, Tidak Memanjang ke Bawah) -->
                <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl shadow-slate-900/10 border border-slate-200/80 overflow-hidden grid grid-cols-1 md:grid-cols-12 md:h-[580px]">

                    <!-- Kolom Kiri (4/12): Daftar Kontak / Percakapan -->
                    <div class="md:col-span-4 border-b md:border-b-0 md:border-r border-slate-200/70 bg-slate-50/70 p-5 flex flex-col min-h-0 overflow-hidden">
                        <div class="flex items-center justify-between mb-4 shrink-0">
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">
                                {{ $tab === 'cs' ? (Auth::user()->role === 'admin' ? '📥 Daftar Chat Masuk User' : '🎧 Layanan Bantuan') : '👥 Daftar Obrolan' }}
                            </h3>
                            @if(isset($partners) && $partners->count() > 0)
                                <span class="text-[11px] font-extrabold bg-indigo-100 text-indigo-700 px-2.5 py-0.5 rounded-full">
                                    {{ $partners->count() }}
                                </span>
                            @endif
                        </div>

                        @if($tab === 'cs' && Auth::user()->role !== 'admin')
                            <div class="p-4 rounded-2xl bg-gradient-to-br from-indigo-600 via-violet-600 to-fuchsia-600 text-white shadow-lg shadow-indigo-500/25 space-y-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center text-lg">
                                        🤖
                                    </div>
                                    <div>
                                        <p class="font-extrabold text-sm">CS Pintar Rentara</p>
                                        <span class="inline-flex items-center gap-1.5 text-[11px] text-emerald-200 font-semibold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 animate-pulse"></span>
                                            {{ $isHumanSessionActive ? 'Terhubung ke Admin CS' : 'AI Aktif 24/7 + Admin' }}
                                        </span>
                                    </div>
                                </div>
                                <p class="text-xs text-indigo-100 leading-relaxed">
                                    {{ $isHumanSessionActive
                                        ? 'Saat ini kamu sedang dalam sesi obrolan langsung bersama Admin CS Rentara. Klik Akhiri Sesi jika sudah selesai.'
                                        : 'Tanya apa saja seputar cara sewa, tarif ongkir, verifikasi KTP, atau pencairan dana—AI akan langsung menjawab! ✨' }}
                                </p>
                                <div class="pt-2 border-t border-white/15">
                                    @if($isHumanSessionActive)
                                        <form action="{{ route('chat.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="receiver_id" value="{{ $activePartner->id }}">
                                            <input type="hidden" name="is_cs" value="1">
                                            <input type="hidden" name="action" value="end_human_session">
                                            <button type="submit"
                                                    class="w-full py-2 px-3 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-white text-xs font-extrabold transition flex items-center justify-center gap-1.5 shadow-sm">
                                                ✅ Akhiri Sesi & Aktifkan AI
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" onclick="sendInstantHumanRequest()"
                                                class="w-full py-2 px-3 rounded-xl bg-white/15 hover:bg-white text-white hover:text-indigo-700 text-xs font-extrabold transition flex items-center justify-center gap-1.5">
                                            👩‍💻 Hubungkan ke CS Manusia
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @else
                            @if($partners->isEmpty())
                                <div class="bg-white p-6 rounded-2xl border border-dashed border-slate-200 text-center my-auto">
                                    <span class="text-3xl block mb-2">💭</span>
                                    <p class="text-xs font-bold text-slate-700">Belum ada percakapan</p>
                                    <p class="text-[11px] text-slate-400 mt-1 leading-relaxed">
                                        {{ $tab === 'cs' ? 'Belum ada pesan masuk dari user ke CS.' : 'Klik tombol "Chat Pemilik" di halaman detail barang untuk mulai bertanya.' }}
                                    </p>
                                </div>
                            @else
                                <div class="flex-1 space-y-2.5 overflow-y-auto pr-1">
                                    @foreach($partners as $p)
                                        @php
                                            $isActive = $activePartner && $activePartner->id === $p->id;
                                            $needsHumanAdmin = false;
                                            if ($tab === 'cs' && Auth::user()->role === 'admin') {
                                                $lastReplyToUser = \App\Models\Message::where('is_cs', true)
                                                    ->where('sender_id', Auth::id())
                                                    ->where('receiver_id', $p->id)
                                                    ->orderByDesc('id')
                                                    ->first();
                                                $needsHumanAdmin = $lastReplyToUser
                                                    && !str_contains($lastReplyToUser->message, 'telah **diakhiri**')
                                                    && str_contains($lastReplyToUser->message, 'Admin CS Manusia');
                                            }
                                        @endphp
                                        <a href="{{ route('chat.index', ['tab' => $tab, 'user_id' => $p->id]) }}"
                                           class="flex items-center gap-3 p-3.5 rounded-2xl border transition-all {{ $isActive ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white border-transparent shadow-md shadow-indigo-500/25' : ($needsHumanAdmin ? 'bg-rose-50/80 text-slate-900 border-rose-300 hover:border-rose-400' : 'bg-white text-slate-800 border-slate-200/70 hover:border-indigo-300 hover:bg-indigo-50/40') }}">
                                            <div class="w-10 h-10 shrink-0 rounded-2xl flex items-center justify-center font-extrabold text-sm uppercase {{ $isActive ? 'bg-white/20 text-white' : ($needsHumanAdmin ? 'bg-rose-600 text-white' : 'bg-gradient-to-tr from-indigo-500 to-fuchsia-500 text-white') }}">
                                                {{ substr($p->name, 0, 1) }}
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <div class="flex items-center justify-between gap-1.5">
                                                    <p class="font-extrabold text-sm truncate">{{ $p->name }}</p>
                                                    @if($needsHumanAdmin)
                                                        <span class="shrink-0 text-[10px] font-extrabold bg-rose-600 text-white px-2 py-0.5 rounded-full animate-pulse">
                                                            🚨 Butuh Admin
                                                        </span>
                                                    @endif
                                                </div>
                                                <p class="text-xs truncate {{ $isActive ? 'text-indigo-100' : 'text-slate-400' }}">
                                                    {{ $p->email }}
                                                </p>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        @endif
                    </div>

                    <!-- Kolom Kanan (8/12): Ruang Obrolan (Scroll Terisolasi di Dalam) -->
                    <div class="md:col-span-8 flex flex-col justify-between bg-white h-[540px] md:h-full min-h-0 overflow-hidden">
                        @if(!$activePartner)
                            <div class="flex-1 flex flex-col items-center justify-center p-10 text-center">
                                <div class="w-16 h-16 rounded-3xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-3xl mb-3">
                                    💬
                                </div>
                                <h3 class="font-extrabold text-slate-900 text-base">Mulai Obrolan Yuk!</h3>
                                <p class="text-xs text-slate-500 max-w-xs mt-1">
                                    Pilih kontak atau daftar pesan masuk di sebelah kiri untuk membuka ruang percakapan.
                                </p>
                            </div>
                        @else
                            <!-- Header Ruang Chat (Tetap di Atas) -->
                            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-2 bg-white/95 backdrop-blur-md shrink-0">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-indigo-600 to-fuchsia-500 text-white font-extrabold text-sm flex items-center justify-center uppercase shadow-sm">
                                        {{ $tab === 'cs' && Auth::user()->role !== 'admin' ? ($isHumanSessionActive ? '👩‍💻' : '🤖') : substr($activePartner->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-extrabold text-slate-900 text-sm sm:text-base">
                                            {{ $tab === 'cs' && Auth::user()->role !== 'admin' ? 'Customer Service Rentara 🎧' : $activePartner->name }}
                                        </p>
                                        @if($activeItem)
                                            <p class="text-xs text-indigo-600 font-semibold">
                                                📦 Topik Barang: <strong>{{ $activeItem->name }}</strong>
                                            </p>
                                        @else
                                            <p class="text-[11px] text-slate-400">
                                                @if($tab === 'cs')
                                                    {{ $isHumanSessionActive ? 'Mode Sesi Admin CS Manusia Aktif' : 'Dijawab instan oleh AI • Eskalasi ke Admin Manusia tersedia' }}
                                                @else
                                                    {{ $activePartner->email }}
                                                @endif
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex items-center gap-2">
                                    @if($tab === 'cs')
                                        @if($isHumanSessionActive)
                                            <form action="{{ route('chat.store') }}" method="POST" onsubmit="return confirm('Akhiri sesi obrolan Admin CS? Riwayat chat lama tetap tersimpan dan AI akan aktif kembali.');">
                                                @csrf
                                                <input type="hidden" name="receiver_id" value="{{ $activePartner->id }}">
                                                <input type="hidden" name="is_cs" value="1">
                                                <input type="hidden" name="action" value="end_human_session">
                                                <button type="submit"
                                                        class="inline-flex items-center gap-1 text-[11px] font-extrabold bg-emerald-600 hover:bg-emerald-700 text-white px-3.5 py-1.5 rounded-full shadow-sm transition">
                                                    ✅ Akhiri Sesi
                                                </button>
                                            </form>
                                        @elseif(Auth::user()->role !== 'admin')
                                            <button type="button" onclick="sendInstantHumanRequest()"
                                                    class="hidden sm:inline-flex items-center gap-1 text-[11px] font-extrabold bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 px-3 py-1.5 rounded-full transition">
                                                👩‍💻 Minta CS Manusia
                                            </button>
                                        @endif
                                    @endif

                                    <span class="inline-flex items-center gap-1.5 text-xs bg-emerald-50 border border-emerald-200/80 text-emerald-700 font-extrabold px-3 py-1 rounded-full">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                        Online
                                    </span>

                                    @if(Auth::user()->role === 'admin' || $tab !== 'cs')
                                        <a href="{{ route('chat.index', ['tab' => $tab]) }}"
                                           title="Keluar dari ruang obrolan ini"
                                           class="inline-flex items-center gap-1 text-xs font-extrabold bg-slate-100 hover:bg-rose-100 text-slate-600 hover:text-rose-700 border border-slate-200/80 hover:border-rose-200 px-3 py-1.5 rounded-full transition">
                                            <span>✕</span>
                                            <span class="hidden sm:inline">Tutup Chat</span>
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <!-- Area Bubble Pesan (Hanya Bagian Ini yang Scroll) -->
                            <div id="chat_scroll_box" class="flex-1 min-h-0 p-5 sm:p-6 space-y-3.5 overflow-y-auto scroll-smooth bg-gradient-to-b from-slate-50/80 to-indigo-50/20">
                                @if($messages->isEmpty())
                                    <div class="text-center py-10">
                                        <span class="text-3xl block mb-2">{{ $tab === 'cs' ? '🤖' : '👋' }}</span>
                                        <p class="text-xs font-bold text-slate-700">
                                            {{ $tab === 'cs' ? 'Halo! Asisten AI Rentara siap membantu kamu' : 'Belum ada riwayat pesan di sini' }}
                                        </p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">
                                            Pilih pertanyaan cepat di bawah atau ketik pertanyaanmu langsung!
                                        </p>
                                    </div>
                                @else
                                    @foreach($messages as $msg)
                                        @php
                                            $isMe = $msg->sender_id === Auth::id();
                                            $isAiReply = str_starts_with($msg->message, '🤖 Asisten AI Rentara:');
                                            $isSessionEnded = str_contains($msg->message, 'telah **diakhiri**');
                                            $isEscalated = !$isSessionEnded && str_contains($msg->message, 'Admin CS Manusia');

                                            $formattedText = preg_replace('/\s+(\d+\.\s)/', "\n$1", $msg->message);
                                            $formattedText = preg_replace('/\s+([-•]\s)/', "\n$1", $formattedText);
                                            $safeHtml = e($formattedText);
                                            $safeHtml = preg_replace('/\*\*(.*?)\*\*/s', '<strong class="font-extrabold">$1</strong>', $safeHtml);
                                        @endphp

                                        @if($isSessionEnded)
                                            <!-- Pembatas Sesi Selesai (Riwayat Lama Tetap Aman) -->
                                            <div class="my-3 flex flex-col items-center">
                                                <div class="max-w-md w-full bg-emerald-50/90 border border-emerald-200 text-emerald-900 rounded-2xl px-4 py-3 text-xs text-center shadow-sm">
                                                    <div class="leading-relaxed whitespace-pre-line">{!! $safeHtml !!}</div>
                                                    <p class="text-[10px] text-emerald-600 font-bold mt-1">
                                                        {{ $msg->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                                                    </p>
                                                </div>
                                            </div>
                                        @else
                                            <div class="flex items-end gap-2 {{ $isMe ? 'justify-end' : 'justify-start' }}">
                                                @if(!$isMe)
                                                    <div class="w-7 h-7 shrink-0 rounded-full {{ $isAiReply ? 'bg-indigo-100 text-indigo-700' : 'bg-slate-200 text-slate-700' }} font-extrabold text-[11px] flex items-center justify-center uppercase">
                                                        {{ $isAiReply ? '🤖' : substr($activePartner->name, 0, 1) }}
                                                    </div>
                                                @endif

                                                <div class="max-w-xs sm:max-w-md px-4 py-3 rounded-2xl text-sm shadow-sm {{ $isMe ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white rounded-br-sm shadow-indigo-500/20' : ($isEscalated ? 'bg-amber-50/90 text-slate-800 border border-amber-300 rounded-bl-sm' : 'bg-white text-slate-800 border border-slate-200/70 rounded-bl-sm') }}">
                                                    @if(!$isMe && $tab === 'cs')
                                                        <div class="mb-1.5 flex items-center gap-1.5">
                                                            @if($isEscalated)
                                                                <span class="text-[10px] font-extrabold bg-amber-200/80 text-amber-900 px-2 py-0.5 rounded-full">
                                                                    🔔 Dialihkan ke Admin CS Manusia
                                                                </span>
                                                            @elseif($isAiReply)
                                                                <span class="text-[10px] font-extrabold bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded-full">
                                                                    ✨ Dijawab Otomatis oleh AI
                                                                </span>
                                                            @else
                                                                <span class="text-[10px] font-extrabold bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-full">
                                                                    👩‍💻 Balasan Admin CS
                                                                </span>
                                                            @endif
                                                        </div>
                                                    @endif

                                                    @if($msg->item)
                                                        <div class="text-[11px] font-bold mb-1.5 px-2.5 py-1 rounded-lg {{ $isMe ? 'bg-white/15 text-indigo-100' : 'bg-indigo-50 text-indigo-700' }}">
                                                            📦 {{ $msg->item->name }}
                                                        </div>
                                                    @endif

                                                    <div class="leading-relaxed break-words whitespace-pre-line">{!! $safeHtml !!}</div>

                                                    <p class="text-[10px] mt-1.5 text-right font-medium {{ $isMe ? 'text-indigo-200' : 'text-slate-400' }}">
                                                        {{ $msg->created_at->timezone('Asia/Jakarta')->format('H:i') }} WIB
                                                    </p>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                @endif
                            </div>

                            <!-- Quick Reply Chips & Input Kirim Pesan (Tetap di Bawah) -->
                            <div class="p-4 bg-white border-t border-slate-100 space-y-2.5 shrink-0">
                                <!-- Template Balasan Cepat Interaktif -->
                                <div class="flex items-center gap-1.5 overflow-x-auto pb-1">
                                    <span class="text-[10px] font-extrabold uppercase text-slate-400 shrink-0 mr-1">⚡ Cepat:</span>
                                    @if(Auth::user()->role === 'admin')
                                        <button type="button" onclick="fillQuickMsg('Halo Kak! Saya Admin CS Rentara. Ada yang bisa saya bantu langsung terkait kendala Kakak? 😊')"
                                                class="shrink-0 text-[11px] font-bold bg-indigo-50 text-indigo-700 hover:bg-indigo-100 px-3 py-1 rounded-full transition">
                                            👋 Sapa sebagai Admin
                                        </button>
                                        <button type="button" onclick="fillQuickMsg('Pengajuan & pembayaran Kakak sudah kami verifikasi dan setujui ya! Silakan cek Dashboard. ✅')"
                                                class="shrink-0 text-[11px] font-bold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 px-3 py-1 rounded-full transition">
                                            ✅ Info Disetujui
                                        </button>
                                        <button type="button" onclick="fillQuickMsg('Mohon unggah ulang foto KTP / bukti pembayaran yang lebih jelas agar segera kami proses ya Kak 🙏')"
                                                class="shrink-0 text-[11px] font-bold bg-amber-50 text-amber-700 hover:bg-amber-100 px-3 py-1 rounded-full transition">
                                            📸 Minta Upload Ulang
                                        </button>
                                    @elseif($tab === 'cs')
                                        <button type="button" onclick="fillQuickMsg('Bagaimana cara verifikasi KTP agar bisa menyewa barang?')"
                                                class="shrink-0 text-[11px] font-bold bg-indigo-50 text-indigo-700 hover:bg-indigo-100 px-3 py-1 rounded-full transition">
                                            🪪 Cara Verifikasi KTP
                                        </button>
                                        <button type="button" onclick="fillQuickMsg('Berapa tarif ongkos kirim dan biaya admin di Rentara?')"
                                                class="shrink-0 text-[11px] font-bold bg-fuchsia-50 text-fuchsia-700 hover:bg-fuchsia-100 px-3 py-1 rounded-full transition">
                                            🚚 Tarif Ongkir & Admin
                                        </button>
                                        <button type="button" onclick="fillQuickMsg('Kapan dana hasil sewa cair ke rekening pemilik barang?')"
                                                class="shrink-0 text-[11px] font-bold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 px-3 py-1 rounded-full transition">
                                            💸 Pencairan Dana Pemilik
                                        </button>
                                        @if(!$isHumanSessionActive)
                                            <button type="button" onclick="sendInstantHumanRequest()"
                                                    class="shrink-0 text-[11px] font-bold bg-amber-100 text-amber-900 hover:bg-amber-200 px-3 py-1 rounded-full transition">
                                                👩‍💻 Hubungkan ke CS Manusia
                                            </button>
                                        @endif
                                    @else
                                        <button type="button" onclick="fillQuickMsg('Halo Kak, apakah barang ini masih ready untuk tanggal yang saya pilih? 😊')"
                                                class="shrink-0 text-[11px] font-bold bg-indigo-50 text-indigo-700 hover:bg-indigo-100 px-3 py-1 rounded-full transition">
                                            📦 Tanya Stok
                                        </button>
                                        <button type="button" onclick="fillQuickMsg('Bisa ambil barang jam berapa ya Kak?')"
                                                class="shrink-0 text-[11px] font-bold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 px-3 py-1 rounded-full transition">
                                            ⏰ Tanya Jam Ambil
                                        </button>
                                    @endif
                                </div>

                                <form id="chat_form" action="{{ route('chat.store') }}" method="POST" class="flex items-center gap-2.5">
                                    @csrf
                                    <input type="hidden" name="receiver_id" value="{{ $activePartner->id }}">
                                    <input type="hidden" name="item_id" value="{{ $activeItem?->id }}">
                                    <input type="hidden" name="is_cs" value="{{ $tab === 'cs' ? 1 : 0 }}">

                                    <input type="text" id="chat_message_input" name="message" required
                                           placeholder="{{ $tab === 'cs' && Auth::user()->role !== 'admin' ? ($isHumanSessionActive ? 'Ketik pesan untuk Admin CS Rentara...' : 'Tanya Asisten AI Rentara di sini...') : 'Ketik pesan seru kamu di sini...' }}"
                                           class="flex-1 bg-slate-50 border-slate-200 rounded-2xl text-sm font-medium px-4 py-3 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                    <button type="submit" id="chat_submit_btn"
                                            class="bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-600 text-white font-extrabold px-6 py-3 rounded-2xl text-sm shadow-md shadow-indigo-500/25 hover:shadow-lg hover:-translate-y-0.5 transition-all">
                                        Kirim 🚀
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>

                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const scrollBox = document.getElementById('chat_scroll_box');
            if (scrollBox) {
                scrollBox.scrollTop = scrollBox.scrollHeight;
            }

            const chatForm = document.getElementById('chat_form');
            const submitBtn = document.getElementById('chat_submit_btn');
            if (chatForm && submitBtn) {
                chatForm.addEventListener('submit', function() {
                    submitBtn.disabled = true;
                    submitBtn.innerText = 'Memproses... ⏳';
                    submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
                });
            }
        });

        function fillQuickMsg(text) {
            const input = document.getElementById('chat_message_input');
            if (input) {
                input.value = text;
                input.focus();
            }
        }

        function sendInstantHumanRequest() {
            const input = document.getElementById('chat_message_input');
            const form = document.getElementById('chat_form');
            if (input && form) {
                input.value = 'Saya ingin bicara dengan Admin CS manusia.';
                form.requestSubmit();
            }
        }
    </script>
</x-app-layout>