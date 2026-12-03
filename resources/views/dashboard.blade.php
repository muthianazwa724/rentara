<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard Saya — {{ Auth::user()->name }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('home') }}" class="bg-gray-100 text-gray-800 text-xs font-semibold px-3 py-2 rounded-lg hover:bg-gray-200">
                    Cari Barang Sewaan
                </a>
                <a href="{{ route('user.items.create') }}" class="bg-blue-600 text-white text-xs font-semibold px-3 py-2 rounded-lg hover:bg-blue-700">
                    + Sewakan Barang Saya
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if(session('success'))
                <div class="bg-emerald-100 border border-emerald-400 text-emerald-800 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Ringkasan Status Akun -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white p-5 rounded-xl shadow-sm">
                    <p class="text-xs text-gray-500">Status Verifikasi KTP</p>
                    <p class="text-lg font-bold mt-1 capitalize {{ Auth::user()->ktp_status === 'terverifikasi' ? 'text-emerald-600' : 'text-amber-600' }}">
                        {{ Auth::user()->ktp_status }}
                    </p>
                    @if(Auth::user()->ktp_status !== 'terverifikasi')
                        <a href="{{ route('verification.index') }}" class="text-xs text-blue-600 underline mt-1 inline-block">Lengkapi sekarang &rarr;</a>
                    @endif
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm">
                    <p class="text-xs text-gray-500">Status Mahasiswa (KRS)</p>
                    <p class="text-lg font-bold mt-1 capitalize {{ Auth::user()->student_status === 'terverifikasi' ? 'text-indigo-600' : 'text-gray-700' }}">
                        {{ Auth::user()->student_status }}
                    </p>
                    @if(Auth::user()->student_status !== 'terverifikasi')
                        <a href="{{ route('verification.index') }}" class="text-xs text-blue-600 underline mt-1 inline-block">Ajukan diskon 15% &rarr;</a>
                    @endif
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm">
                    <p class="text-xs text-gray-500">Skor Kepercayaan Anda</p>
                    <p class="text-lg font-bold mt-1 text-blue-700">{{ Auth::user()->trust_score }} Poin</p>
                    <p class="text-xs text-gray-400 mt-1">Bertambah +5 tiap sewa selesai tepat waktu</p>
                </div>
            </div>

            <!-- Tabel 1: Barang yang Saya Sewa (Sebagai Penyewa) -->
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Riwayat Penyewaan Saya ({{ $myLoans->count() }})</h3>
                @if($myLoans->isEmpty())
                    <p class="text-sm text-gray-500">Anda belum pernah menyewa barang. <a href="{{ route('home') }}" class="text-blue-600 underline">Lihat katalog barang</a>.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 text-gray-600 border-b">
                                <tr>
                                    <th class="p-3">Barang</th>
                                    <th class="p-3">Tanggal Sewa</th>
                                    <th class="p-3">Total Tagihan</th>
                                    <th class="p-3">DP (50%)</th>
                                    <th class="p-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($myLoans as $loan)
                                    <tr>
                                        <td class="p-3 font-medium">{{ $loan->item->name }}</td>
                                        <td class="p-3">{{ $loan->start_date }} s/d {{ $loan->end_date }}</td>
                                        <td class="p-3">Rp {{ number_format($loan->total_price, 0, ',', '.') }}</td>
                                        <td class="p-3 font-semibold text-blue-700">Rp {{ number_format($loan->dp_amount, 0, ',', '.') }}</td>
                                        <td class="p-3">
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 capitalize">
                                                {{ str_replace('_', ' ', $loan->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Tabel 2: Barang Milik Saya yang Disewakan (Sebagai Pemilik) -->
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Barang Milik Saya yang Disewakan ({{ $myItems->count() }})</h3>
                @if($myItems->isEmpty())
                    <p class="text-sm text-gray-500">Anda belum mendaftarkan barang untuk disewakan.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 text-gray-600 border-b">
                                <tr>
                                    <th class="p-3">Nama Barang</th>
                                    <th class="p-3">Kategori</th>
                                    <th class="p-3">Tarif/Hari</th>
                                    <th class="p-3">Status Persetujuan Admin</th>
                                    <th class="p-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($myItems as $item)
                                    <tr>
                                        <td class="p-3 font-medium">{{ $item->name }}</td>
                                        <td class="p-3">{{ $item->category->name }}</td>
                                        <td class="p-3">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}</td>
                                        <td class="p-3">
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize
                                                {{ $item->status === 'tersedia' ? 'bg-emerald-100 text-emerald-800' :
                                                   ($item->status === 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                                                {{ str_replace('_', ' ', $item->status) }}
                                            </span>
                                        </td>
                                        <td class="p-3">
                                            <form action="{{ route('user.items.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus barang ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-600 text-white text-xs font-semibold px-3 py-1.5 rounded hover:bg-red-700">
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