<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">
            Buat Akun Rentara ✨
        </h1>
        <p class="text-xs text-slate-500 mt-1">
            Mulai sewa barang kebutuhanmu atau sewakan barangmu sendiri
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Nama Lengkap -->
        <div>
            <label for="name" class="block text-xs font-extrabold text-slate-700 mb-1.5">
                Nama Lengkap
            </label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   placeholder="Masukkan nama lengkap"
                   class="w-full bg-slate-50 border-slate-200 rounded-2xl text-sm font-medium px-4 py-3 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
            <x-input-error :messages="$errors->get('name')" class="mt-1.5 text-xs" />
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-xs font-extrabold text-slate-700 mb-1.5">
                Alamat Email
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                   placeholder="nama@email.com"
                   class="w-full bg-slate-50 border-slate-200 rounded-2xl text-sm font-medium px-4 py-3 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-extrabold text-slate-700 mb-1.5">
                Kata Sandi
            </label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   placeholder="Minimal 8 karakter"
                   class="w-full bg-slate-50 border-slate-200 rounded-2xl text-sm font-medium px-4 py-3 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs" />
        </div>

        <!-- Konfirmasi Password -->
        <div>
            <label for="password_confirmation" class="block text-xs font-extrabold text-slate-700 mb-1.5">
                Ulangi Kata Sandi
            </label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   placeholder="Ketik ulang kata sandi"
                   class="w-full bg-slate-50 border-slate-200 rounded-2xl text-sm font-medium px-4 py-3 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-xs" />
        </div>

        <!-- Tombol Submit -->
        <div class="pt-2">
            <button type="submit"
                    class="w-full py-3.5 px-6 rounded-2xl bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-600 hover:from-indigo-500 hover:to-fuchsia-500 text-white font-extrabold text-sm shadow-lg shadow-indigo-500/30 hover:shadow-xl hover:-translate-y-0.5 transition-all">
                Daftar Akun Baru 🎉
            </button>
        </div>

        <!-- Link Login -->
        <div class="pt-4 border-t border-slate-100 text-center">
            <p class="text-xs text-slate-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-extrabold text-indigo-600 hover:text-fuchsia-600 transition">
                    Masuk di sini
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>