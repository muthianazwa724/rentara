<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Verifikasi Identitas (KTP) & Status Mahasiswa (KRS)
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-emerald-100 border border-emerald-400 text-emerald-800 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Kotak 1: Verifikasi KTP (Wajib) -->
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">1. Verifikasi KTP (Wajib untuk Menyewa)</h3>
                        <p class="text-sm text-gray-500">Data KTP hanya dilihat Admin sebagai jaminan keamanan dan tidak dipublikasikan.</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold
                        {{ $user->ktp_status === 'terverifikasi' ? 'bg-emerald-100 text-emerald-800' :
                           ($user->ktp_status === 'menunggu' ? 'bg-amber-100 text-amber-800' :
                           ($user->ktp_status === 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-700')) }}">
                        Status: {{ ucfirst($user->ktp_status) }}
                    </span>
                </div>

                @if($user->ktp_status === 'terverifikasi')
                    <p class="text-sm text-emerald-700 bg-emerald-50 p-3 rounded-lg">
                        Identitas KTP Anda sudah terverifikasi. Anda sudah dapat mengajukan penyewaan barang!
                    </p>
                @else
                    <form action="{{ route('verification.ktp') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Lengkap Sesuai KTP</label>
                                <input type="text" name="ktp_name" value="{{ old('ktp_name', $user->ktp_name) }}" required
                                       class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nomor WhatsApp / HP Aktif</label>
                                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="0812..." required
                                       class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Foto KTP (Maks. 2MB)</label>
                                <input type="file" name="ktp_photo" accept="image/*" required class="mt-1 block w-full text-sm text-gray-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Foto Selfie Memegang KTP (Maks. 2MB)</label>
                                <input type="file" name="ktp_selfie" accept="image/*" required class="mt-1 block w-full text-sm text-gray-500">
                            </div>
                        </div>

                        <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">
                            Kirim Verifikasi KTP
                        </button>
                    </form>
                @endif
            </div>

            <!-- Kotak 2: Verifikasi KRS Mahasiswa (Opsional) -->
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">2. Status Mahasiswa Aktif via KRS (Opsional)</h3>
                        <p class="text-sm text-gray-500">Unggah tangkapan layar/foto KRS semester aktif untuk membuka diskon 15% & paket mahasiswa.</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold
                        {{ $user->student_status === 'terverifikasi' ? 'bg-emerald-100 text-emerald-800' :
                           ($user->student_status === 'menunggu' ? 'bg-amber-100 text-amber-800' :
                           ($user->student_status === 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-700')) }}">
                        Status: {{ ucfirst($user->student_status) }}
                    </span>
                </div>

                @if($user->student_status === 'terverifikasi')
                    <p class="text-sm text-emerald-700 bg-emerald-50 p-3 rounded-lg">
                        Status Mahasiswa Aktif Anda terverifikasi! Diskon mahasiswa otomatis aktif saat Anda menyewa barang.
                    </p>
                @else
                    <form action="{{ route('verification.krs') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Foto / Screenshot KRS Semester Berjalan (Maks. 2MB)</label>
                            <input type="file" name="krs_photo" accept="image/*" required class="mt-1 block w-full text-sm text-gray-500">
                        </div>

                        <button type="submit" class="bg-indigo-600 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700">
                            Ajukan Status Mahasiswa
                        </button>
                    </form>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>