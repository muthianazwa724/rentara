@php
    $pendingHumanCsCount = 0;
    if (Auth::check() && Auth::user()->role === 'admin' && class_exists(\App\Models\Message::class)) {
        $adminId = Auth::id();
        $csSenderIds = \App\Models\Message::where('is_cs', true)
            ->where('sender_id', '!=', $adminId)
            ->distinct()
            ->pluck('sender_id');

        foreach ($csSenderIds as $uid) {
            $lastAdminReply = \App\Models\Message::where('is_cs', true)
                ->where('sender_id', $adminId)
                ->where('receiver_id', $uid)
                ->orderByDesc('id')
                ->first();

            // Jika pesan terakhir dari sisi Admin adalah eskalasi ke Admin CS Manusia (belum dibalas manual oleh Admin)
            if ($lastAdminReply && str_contains($lastAdminReply->message, 'Admin CS Manusia')) {
                $pendingHumanCsCount++;
            }
        }
    }
@endphp

<nav x-data="{ open: false }" class="sticky top-0 z-50 bg-white/80 backdrop-blur-xl border-b border-slate-200/70 transition-all">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <!-- Brand & Links -->
            <div class="flex items-center gap-8">
                <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-2xl overflow-hidden flex items-center justify-center group-hover:scale-105 group-hover:rotate-3 transition-transform">
                        <img src="{{ asset('images/logo-rentara.png') }}" alt="Logo Rentara"
                             class="w-full h-full object-cover scale-150">
                    </div>
                    <span class="text-2xl font-extrabold tracking-tight bg-gradient-to-r from-slate-900 via-indigo-900 to-violet-800 bg-clip-text text-transparent">
                        Rentara<span class="text-indigo-600">.</span>
                    </span>
                </a>

                <div class="hidden sm:flex items-center space-x-1.5">
                    <a href="{{ url('/') }}" class="px-3.5 py-2 rounded-full text-sm font-semibold transition-all {{ request()->is('/') ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-500/30' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/70' }}">
                        ✨ Jelajah
                    </a>

                    @auth
                        @if(Auth::user()->role !== 'admin')
                            <a href="{{ route('dashboard') }}" class="px-3.5 py-2 rounded-full text-sm font-semibold transition-all {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-500/30' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/70' }}">
                                📊 Dashboard
                            </a>

                            @if(Route::has('chat.index'))
                                <a href="{{ route('chat.index', ['tab' => 'cs']) }}" class="px-3.5 py-2 rounded-full text-sm font-semibold transition-all {{ request()->routeIs('chat.*') ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-500/30' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/70' }}">
                                    💬 Pesan CS
                                </a>
                            @elseif(Route::has('messages.index'))
                                <a href="{{ route('messages.index') }}" class="px-3.5 py-2 rounded-full text-sm font-semibold transition-all {{ request()->routeIs('messages.*') ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-500/30' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/70' }}">
                                    💬 Pesan CS
                                </a>
                            @endif

                            @if(Route::has('verification.index'))
                                <a href="{{ route('verification.index') }}" class="px-3.5 py-2 rounded-full text-sm font-semibold transition-all {{ request()->routeIs('verification.*') ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-500/30' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/70' }}">
                                    🪪 Verifikasi
                                </a>
                            @endif

                            @if(Route::has('user.items.create'))
                                <a href="{{ route('user.items.create') }}" class="ml-2 px-4 py-2 rounded-full text-sm font-bold bg-gradient-to-r from-emerald-500 to-teal-500 text-white shadow-sm shadow-emerald-500/25 hover:shadow-md hover:-translate-y-0.5 transition-all">
                                    + Sewakan Barang
                                </a>
                            @endif
                        @else
                            @if(Route::has('chat.index'))
                                <a href="{{ route('chat.index', ['tab' => 'cs']) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-sm font-semibold transition-all {{ request()->routeIs('chat.*') ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-500/30' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/70' }}">
                                    <span>💬 Pesan CS</span>
                                    @if($pendingHumanCsCount > 0)
                                        <span class="inline-flex items-center gap-1 bg-rose-600 text-white text-[11px] font-extrabold px-2 py-0.5 rounded-full animate-pulse shadow-sm">
                                            🔔 {{ $pendingHumanCsCount }}
                                        </span>
                                    @endif
                                </a>
                            @endif

                            @if(Route::has('admin.dashboard'))
                                <a href="{{ route('admin.dashboard') }}" class="ml-2 px-4 py-2 rounded-full text-sm font-bold bg-gradient-to-r from-amber-500 to-orange-500 text-white shadow-sm shadow-amber-500/25 hover:shadow-md hover:-translate-y-0.5 transition-all">
                                    🛡️ Panel Admin
                                </a>
                            @endif
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Right Side -->
            <div class="hidden sm:flex sm:items-center sm:gap-3">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-full bg-slate-100/80 hover:bg-indigo-50 border border-slate-200/80 text-sm font-semibold text-slate-700 transition-all">
                                <span class="w-7 h-7 rounded-full bg-gradient-to-tr from-indigo-500 to-pink-500 text-white flex items-center justify-center text-xs font-bold uppercase">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </span>
                                <span>{{ Auth::user()->name }}</span>
                                <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">⚙️ Profil Akun</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-rose-600 font-semibold">
                                    🚪 Keluar
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-full text-sm font-bold text-slate-700 hover:text-indigo-600 transition">Masuk</a>
                    <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-full text-sm font-bold bg-slate-900 text-white hover:bg-indigo-600 shadow-sm hover:shadow-indigo-500/30 transition-all">
                        Daftar Gratis 🚀
                    </a>
                @endauth
            </div>

            <!-- Hamburger Mobile -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="relative p-2 rounded-xl text-slate-500 hover:bg-slate-100">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    @if($pendingHumanCsCount > 0)
                        <span class="absolute -top-0.5 -right-0.5 w-4 h-4 rounded-full bg-rose-600 text-white text-[10px] font-extrabold flex items-center justify-center">
                            {{ $pendingHumanCsCount }}
                        </span>
                    @endif
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white/95 backdrop-blur-lg border-t border-slate-100 px-4 pt-3 pb-4 space-y-2">
        <a href="{{ url('/') }}" class="block px-3 py-2 rounded-xl font-semibold text-slate-700 hover:bg-indigo-50">✨ Jelajah Katalog</a>
        @auth
            @if(Auth::user()->role !== 'admin')
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-xl font-semibold text-slate-700 hover:bg-indigo-50">📊 Dashboard</a>
                @if(Route::has('chat.index'))
                    <a href="{{ route('chat.index', ['tab' => 'cs']) }}" class="block px-3 py-2 rounded-xl font-semibold text-slate-700 hover:bg-indigo-50">💬 Pesan CS</a>
                @elseif(Route::has('messages.index'))
                    <a href="{{ route('messages.index') }}" class="block px-3 py-2 rounded-xl font-semibold text-slate-700 hover:bg-indigo-50">💬 Pesan CS</a>
                @endif
                <a href="{{ route('verification.index') }}" class="block px-3 py-2 rounded-xl font-semibold text-slate-700 hover:bg-indigo-50">🪪 Verifikasi KTP</a>
                <a href="{{ route('user.items.create') }}" class="block px-3 py-2 rounded-xl font-bold bg-emerald-500 text-white text-center">+ Sewakan Barang</a>
            @else
                @if(Route::has('chat.index'))
                    <a href="{{ route('chat.index', ['tab' => 'cs']) }}" class="flex items-center justify-between px-3 py-2 rounded-xl font-semibold text-slate-700 hover:bg-indigo-50">
                        <span>💬 Pesan CS</span>
                        @if($pendingHumanCsCount > 0)
                            <span class="bg-rose-600 text-white text-xs font-extrabold px-2 py-0.5 rounded-full">🔔 {{ $pendingHumanCsCount }} Butuh Admin</span>
                        @endif
                    </a>
                @endif
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-xl font-bold bg-amber-500 text-white text-center">🛡️ Panel Admin</a>
            @endif
        @else
            <a href="{{ route('login') }}" class="block px-3 py-2 rounded-xl font-semibold text-slate-700">Masuk</a>
            <a href="{{ route('register') }}" class="block px-3 py-2 rounded-xl font-bold bg-indigo-600 text-white text-center">Daftar Gratis</a>
        @endauth
    </div>
</nav>