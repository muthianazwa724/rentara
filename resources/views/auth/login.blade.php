<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">
            Selamat Datang Kembali 👋
        </h1>
        <p class="text-xs text-slate-500 mt-1">
            Masuk untuk menyewa barang atau kelola barang sewaanmu
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-extrabold text-slate-700 mb-1.5">
                Alamat Email
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="nama@email.com"
                   class="w-full bg-slate-50 border-slate-200 rounded-2xl text-sm font-medium px-4 py-3 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs" />
        </div>

        <!-- Password dengan Toggle Mata -->
        <div x-data="{ showPass: false }">
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-extrabold text-slate-700">
                    Kata Sandi
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-[11px] font-bold text-indigo-600 hover:text-indigo-800 transition">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>

            <div class="relative">
                <input id="password" :type="showPass ? 'text' : 'password'" name="password" required autocomplete="current-password"
                       placeholder="••••••••"
                       class="w-full bg-slate-50 border-slate-200 rounded-2xl text-sm font-medium px-4 py-3 pr-11 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                <button type="button" @click="showPass = !showPass"
                        class="absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-400 hover:text-indigo-600 text-sm transition"
                        title="Tampilkan / Sembunyikan Sandi">
                    <span x-text="showPass ? '🙈' : '👁️'"></span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember"
                       class="rounded-md border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                <span class="ms-2 text-xs font-semibold text-slate-600">Ingat saya di perangkat ini</span>
            </label>
        </div>

        <!-- Tombol Submit -->
        <div class="pt-2">
            <button type="submit"
                    class="w-full py-3.5 px-6 rounded-2xl bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-600 hover:from-indigo-500 hover:to-fuchsia-500 text-white font-extrabold text-sm shadow-lg shadow-indigo-500/30 hover:shadow-xl hover:-translate-y-0.5 transition-all">
                Masuk ke Rentara 🚀
            </button>
        </div>

        <!-- Link Daftar -->
        @if (Route::has('register'))
            <div class="pt-4 border-t border-slate-100 text-center">
                <p class="text-xs text-slate-500">
                    Belum punya akun Rentara?
                    <a href="{{ route('register') }}" class="font-extrabold text-indigo-600 hover:text-fuchsia-600 transition">
                        Daftar Sekarang ✨
                    </a>
                </p>
            </div>
        @endif
    </form>
</x-guest-layout>