<x-app-layout>
    <div class="pb-14">

        <!-- Hero Header -->
        <div class="relative overflow-hidden bg-slate-950 text-white pt-9 pb-16">
            <div class="absolute -top-20 -left-16 w-72 h-72 bg-indigo-600/35 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute top-0 right-0 w-72 h-72 bg-fuchsia-600/25 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <span class="inline-flex items-center gap-2 bg-white/10 border border-white/15 text-indigo-200 text-xs font-bold px-3.5 py-1 rounded-full mb-2.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                        Real-Time Support & Direct Chat
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                        Pusat Pesan & Bantuan CS 💬
                    </h1>
                    <p class="text-slate-300 text-xs sm:text-sm mt-1">
                        Tanya detail barang langsung ke pemilik atau hubungi tim CS Rentara kapan saja.
                    </p>
                </div>

                <!-- Tab Switcher Modern -->
                <div class="inline-flex p-1.5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 self-start sm:self-center">
                    <a href="{{ route('chat.index', ['tab' => 'user']) }}"
                       class="px-4 py-2 rounded-xl text-xs font-extrabold transition-all {{ $tab === 'user' ? 'bg-white text-slate-900 shadow-md' : 'text-slate-200 hover:text-white' }}">
                        💬 Chat Penyewa & Pemilik
                    </a>
                    <a href="{{ route('chat.index', ['tab' => 'cs']) }}"
                       class="px-4 py-2 rounded-xl text-xs font-extrabold transition-all {{ $tab === 'cs' ? 'bg-gradient-to-r from-indigo-500 to-fuchsia-500 text-white shadow-md' : 'text-slate-200 hover:text-white' }}">
                        🎧 Customer Service (CS)
                    </a>
                </div>
            </div>
        </div>

        <!-- Chat Container (Mengambang di Atas Hero) -->
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
            <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl shadow-slate-900/10 border border-slate-200/80 overflow-hidden grid grid-cols-1 md:grid-cols-12 min-h-[540px]">

                <!-- Kolom Kiri (4/12): Daftar Kontak / Percakapan -->
                <div class="md:col-span-4 border-b md:border-b-0 md:border-r border-slate-200/70 bg-slate-50/70 p-5 flex flex-col">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">
                            {{ $tab === 'cs' ? (Auth::user()->role === 'admin' ? '📥 Daftar Keluhan User' : '🎧 Layanan Bantuan') : '👥 Daftar Obrolan' }}
                        </h3>
                        @if(isset($partners) && $partners->count() > 0)
                            <span class="text-[11px] font-extrabold bg-indigo-100 text-indigo-700 px-2.5 py-0.5 rounded-full">
                                {{ $partners->count() }}
                            </span>
                        @endif
                    </div>

                    @if($tab === 'cs' && Auth::user()->role !== 'admin')
                        <div class="p-4 rounded-2xl bg-gradient-to-br from-indigo-600 via-violet-600 to-fuchsia-600 text-white shadow-lg shadow-indigo-500/25">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center text-lg">
                                    🎧
                                </div>
                                <div>
                                    <p class="font-extrabold text-sm">Admin CS Rentara</p>
                                    <span class="inline-flex items-center gap-1.5 text-[11px] text-emerald-200 font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 animate-pulse"></span> Siap Membantu
                                    </span>
                                </div>
                            </div>
                            <p class="text-xs text-indigo-100 mt-3 leading-relaxed">
                                Punya kendala soal verifikasi KTP, pembayaran sewa, atau pencairan dana? Tulis langsung di ruang chat sebelah ya! ✨
                            </p>
                        </div>
                    @else
                        @if($partners->isEmpty())
                            <div class="bg-white p-6 rounded-2xl border border-dashed border-slate-200 text-center my-auto">
                                <span class="text-3xl block mb-2">💭</span>
                                <p class="text-xs font-bold text-slate-700">Belum ada percakapan</p>
                                <p class="text-[11px] text-slate-400 mt-1 leading-relaxed">
                                    {{ $tab === 'cs' ? 'Belum ada pesan keluhan masuk dari user ke CS.' : 'Klik tombol "Chat Pemilik" di halaman detail barang untuk mulai bertanya.' }}
                                </p>
                            </div>
                        @else
                            <div class="space-y-2.5 overflow-y-auto max-h-[430px] pr-1">
                                @foreach($partners as $p)
                                    @php $isActive = $activePartner && $activePartner->id === $p->id; @endphp
                                    <a href="{{ route('chat.index', ['tab' => $tab, 'user_id' => $p->id]) }}"
                                       class="flex items-center gap-3 p-3.5 rounded-2xl border transition-all {{ $isActive ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white border-transparent shadow-md shadow-indigo-500/25' : 'bg-white text-slate-800 border-slate-200/70 hover:border-indigo-300 hover:bg-indigo-50/40' }}">
                                        <div class="w-10 h-10 shrink-0 rounded-2xl flex items-center justify-center font-extrabold text-sm uppercase {{ $isActive ? 'bg-white/20 text-white' : 'bg-gradient-to-tr from-indigo-500 to-fuchsia-500 text-white' }}">
                                            {{ substr($p->name, 0, 1) }}
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="font-extrabold text-sm truncate">{{ $p->name }}</p>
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

                <!-- Kolom Kanan (8/12): Ruang Obrolan -->
                <div class="md:col-span-8 flex flex-col justify-between bg-white">
                    @if(!$activePartner)
                        <div class="flex-1 flex flex-col items-center justify-center p-10 text-center">
                            <div class="w-16 h-16 rounded-3xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-3xl mb-3">
                                💬
                            </div>
                            <h3 class="font-extrabold text-slate-900 text-base">Mulai Obrolan Yuk!</h3>
                            <p class="text-xs text-slate-500 max-w-xs mt-1">
                                Pilih kontak atau daftar keluhan di sebelah kiri untuk membuka ruang percakapan.
                            </p>
                        </div>
                    @else
                        <!-- Header Ruang Chat -->
                        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-white/90 backdrop-blur-md">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-indigo-600 to-fuchsia-500 text-white font-extrabold text-sm flex items-center justify-center uppercase shadow-sm">
                                    {{ $tab === 'cs' && Auth::user()->role !== 'admin' ? 'CS' : substr($activePartner->name, 0, 1) }}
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
                                            {{ $tab === 'cs' ? 'Layanan Bantuan Resmi Rentara' : $activePartner->email }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-xs bg-emerald-50 border border-emerald-200/80 text-emerald-700 font-extrabold px-3 py-1 rounded-full">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                Online
                            </span>
                        </div>

                        <!-- Area Bubble Pesan -->
                        <div id="chat_scroll_box" class="flex-1 p-5 sm:p-6 space-y-3.5 overflow-y-auto max-h-[370px] bg-gradient-to-b from-slate-50/80 to-indigo-50/20">
                            @if($messages->isEmpty())
                                <div class="text-center py-12">
                                    <span class="text-3xl block mb-2">👋</span>
                                    <p class="text-xs font-bold text-slate-600">Belum ada riwayat pesan di sini</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Kirim sapaan atau pilih template pesan cepat di bawah!</p>
                                </div>
                            @else
                                @foreach($messages as $msg)
                                    @php $isMe = $msg->sender_id === Auth::id(); @endphp
                                    <div class="flex items-end gap-2 {{ $isMe ? 'justify-end' : 'justify-start' }}">
                                        @if(!$isMe)
                                            <div class="w-7 h-7 shrink-0 rounded-full bg-slate-200 text-slate-700 font-extrabold text-[11px] flex items-center justify-center uppercase">
                                                {{ substr($activePartner->name, 0, 1) }}
                                            </div>
                                        @endif

                                        <div class="max-w-xs sm:max-w-md px-4 py-3 rounded-2xl text-sm shadow-sm {{ $isMe ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white rounded-br-sm shadow-indigo-500/20' : 'bg-white text-slate-800 border border-slate-200/70 rounded-bl-sm' }}">
                                            @if($msg->item)
                                                <div class="text-[11px] font-bold mb-1.5 px-2.5 py-1 rounded-lg {{ $isMe ? 'bg-white/15 text-indigo-100' : 'bg-indigo-50 text-indigo-700' }}">
                                                    📦 {{ $msg->item->name }}
                                                </div>
                                            @endif
                                            <p class="leading-relaxed break-words">{{ $msg->message }}</p>
                                            <p class="text-[10px] mt-1.5 text-right font-medium {{ $isMe ? 'text-indigo-200' : 'text-slate-400' }}">
                                                {{ $msg->created_at->format('H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        <!-- Quick Reply Chips & Input Kirim Pesan -->
                        <div class="p-4 bg-white border-t border-slate-100 space-y-2.5">
                            <!-- Template Balasan Cepat Interaktif -->
                            <div class="flex items-center gap-1.5 overflow-x-auto pb-1">
                                <span class="text-[10px] font-extrabold uppercase text-slate-400 shrink-0 mr-1">⚡ Cepat:</span>
                                @if(Auth::user()->role === 'admin')
                                    <button type="button" onclick="fillQuickMsg('Halo Kak! Terima kasih sudah menghubungi CS Rentara. Ada yang bisa kami bantu? 😊')"
                                            class="shrink-0 text-[11px] font-bold bg-indigo-50 text-indigo-700 hover:bg-indigo-100 px-3 py-1 rounded-full transition">
                                        👋 Sapa User
                                    </button>
                                    <button type="button" onclick="fillQuickMsg('Pengajuan & pembayaran Kakak sudah kami verifikasi dan setujui ya! Silakan cek Dashboard. ✅')"
                                            class="shrink-0 text-[11px] font-bold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 px-3 py-1 rounded-full transition">
                                        ✅ Info Disetujui
                                    </button>
                                    <button type="button" onclick="fillQuickMsg('Mohon unggah ulang foto KTP / bukti pembayaran yang lebih jelas agar segera kami proses ya Kak 🙏')"
                                            class="shrink-0 text-[11px] font-bold bg-amber-50 text-amber-700 hover:bg-amber-100 px-3 py-1 rounded-full transition">
                                        📸 Minta Upload Ulang
                                    </button>
                                @else
                                    <button type="button" onclick="fillQuickMsg('Halo Kak, apakah barang ini masih ready untuk tanggal yang saya pilih? 😊')"
                                            class="shrink-0 text-[11px] font-bold bg-indigo-50 text-indigo-700 hover:bg-indigo-100 px-3 py-1 rounded-full transition">
                                        📦 Tanya Stok
                                    </button>
                                    <button type="button" onclick="fillQuickMsg('Halo Admin CS, mohon bantu cek status verifikasi KTP / transaksi saya ya 🙏')"
                                            class="shrink-0 text-[11px] font-bold bg-fuchsia-50 text-fuchsia-700 hover:bg-fuchsia-100 px-3 py-1 rounded-full transition">
                                        🪪 Cek Status Verifikasi
                                    </button>
                                    <button type="button" onclick="fillQuickMsg('Bisa ambil barang jam berapa ya Kak?')"
                                            class="shrink-0 text-[11px] font-bold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 px-3 py-1 rounded-full transition">
                                        ⏰ Tanya Jam Ambil
                                    </button>
                                @endif
                            </div>

                            <form action="{{ route('chat.store') }}" method="POST" class="flex items-center gap-2.5">
                                @csrf
                                <input type="hidden" name="receiver_id" value="{{ $activePartner->id }}">
                                <input type="hidden" name="item_id" value="{{ $activeItem?->id }}">
                                <input type="hidden" name="is_cs" value="{{ $tab === 'cs' ? 1 : 0 }}">

                                <input type="text" id="chat_message_input" name="message" required placeholder="Ketik pesan seru kamu di sini..."
                                       class="flex-1 bg-slate-50 border-slate-200 rounded-2xl text-sm font-medium px-4 py-3 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                <button type="submit" class="bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-600 text-white font-extrabold px-6 py-3 rounded-2xl text-sm shadow-md shadow-indigo-500/25 hover:shadow-lg hover:-translate-y-0.5 transition-all">
                                    Kirim 🚀
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>

    <script>
        // Otomatis scroll ke pesan paling bawah saat halaman dibuka
        document.addEventListener('DOMContentLoaded', function() {
            const scrollBox = document.getElementById('chat_scroll_box');
            if (scrollBox) {
                scrollBox.scrollTop = scrollBox.scrollHeight;
            }
        });

        // Isi otomatis dari tombol template cepat
        function fillQuickMsg(text) {
            const input = document.getElementById('chat_message_input');
            if (input) {
                input.value = text;
                input.focus();
            }
        }
    </script>
</x-app-layout>