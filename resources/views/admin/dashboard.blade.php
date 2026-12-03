<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Panel Persetujuan Admin Rentara
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if(session('success'))
                <div class="bg-emerald-100 border border-emerald-400 text-emerald-800 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Bagian 1: Persetujuan KTP & KRS Pengguna -->
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <h3 class="text-lg font-bold text-gray-900 mb-4">1. Verifikasi Identitas (KTP & KRS) ({{ $usersToVerify->count() }})</h3>

                @if($usersToVerify->isEmpty())
                    <p class="text-sm text-gray-500">Tidak ada pengajuan KTP atau KRS yang menunggu.</p>
                @else
                    <div class="space-y-4">
                        @foreach($usersToVerify as $u)
                            <div class="border border-gray-200 rounded-lg p-4 flex flex-col md:flex-row justify-between gap-4">
                                <div>
                                    <p class="font-bold text-gray-900">{{ $u->name }} <span class="text-xs font-normal text-gray-500">({{ $u->email }})</span></p>
                                    <p class="text-sm text-gray-600">Nama KTP: <strong>{{ $u->ktp_name ?? '-' }}</strong> | No HP: <strong>{{ $u->phone ?? '-' }}</strong></p>
                                    <div class="flex flex-wrap gap-3 mt-2 text-xs">
                                        @if($u->ktp_photo)
                                            <a href="{{ asset('storage/' . $u->ktp_photo) }}" target="_blank" class="text-blue-600 underline">Lihat Foto KTP</a>
                                        @endif
                                        @if($u->ktp_selfie)
                                            <a href="{{ asset('storage/' . $u->ktp_selfie) }}" target="_blank" class="text-blue-600 underline">Lihat Selfie KTP</a>
                                        @endif
                                        @if($u->krs_photo)
                                            <a href="{{ asset('storage/' . $u->krs_photo) }}" target="_blank" class="text-indigo-600 underline font-semibold">Lihat Foto KRS</a>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex flex-col gap-2 justify-center">
                                    @if($u->ktp_status === 'menunggu')
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-semibold">KTP:</span>
                                            <form action="{{ route('admin.verify.ktp', $u) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="terverifikasi">
                                                <button class="bg-emerald-600 text-white text-xs px-3 py-1.5 rounded hover:bg-emerald-700">Setujui</button>
                                            </form>
                                            <form action="{{ route('admin.verify.ktp', $u) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="ditolak">
                                                <button class="bg-red-600 text-white text-xs px-3 py-1.5 rounded hover:bg-red-700">Tolak</button>
                                            </form>
                                        </div>
                                    @endif

                                    @if($u->student_status === 'menunggu')
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-semibold">KRS:</span>
                                            <form action="{{ route('admin.verify.student', $u) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="terverifikasi">
                                                <button class="bg-indigo-600 text-white text-xs px-3 py-1.5 rounded hover:bg-indigo-700">Setujui</button>
                                            </form>
                                            <form action="{{ route('admin.verify.student', $u) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="ditolak">
                                                <button class="bg-red-600 text-white text-xs px-3 py-1.5 rounded hover:bg-red-700">Tolak</button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Bagian 2: Persetujuan Barang Baru dari User -->
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <h3 class="text-lg font-bold text-gray-900 mb-4">2. Pengajuan Barang Sewaan dari User ({{ $pendingItems->count() }})</h3>

                @if($pendingItems->isEmpty())
                    <p class="text-sm text-gray-500">Tidak ada barang baru yang menunggu persetujuan.</p>
                @else
                    <div class="space-y-4">
                        @foreach($pendingItems as $item)
                            <div class="border border-gray-200 rounded-lg p-4 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                                <div class="flex gap-4 items-center">
                                    @if($item->image)
                                        <img src="{{ asset('storage/' . $item->image) }}" class="w-16 h-16 object-cover rounded-lg">
                                    @endif
                                    <div>
                                        <p class="font-bold text-gray-900">{{ $item->name }} <span class="text-xs font-normal text-blue-600">({{ $item->category->name }})</span></p>
                                        <p class="text-xs text-gray-500">Pemilik: <strong>{{ $item->owner->name ?? 'Sistem' }}</strong></p>
                                        <p class="text-sm text-gray-700 mt-1">
                                            Tarif: <strong>Rp {{ number_format($item->price_per_day, 0, ',', '.') }}/hari</strong> | Deposit: <strong>Rp {{ number_format($item->deposit, 0, ',', '.') }}</strong>
                                        </p>
                                    </div>
                                </div>

                                <div class="flex gap-2">
                                    <form action="{{ route('admin.approve.item', $item) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="tersedia">
                                        <button class="bg-emerald-600 text-white text-xs font-semibold px-4 py-2 rounded-lg hover:bg-emerald-700">Setujui & Tayangkan</button>
                                    </form>
                                    <form action="{{ route('admin.approve.item', $item) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="ditolak">
                                        <button class="bg-red-600 text-white text-xs font-semibold px-4 py-2 rounded-lg hover:bg-red-700">Tolak</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Bagian 3: Persetujuan & Kelola Transaksi Sewa -->
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <h3 class="text-lg font-bold text-gray-900 mb-4">3. Transaksi Penyewaan Aktif ({{ $pendingLoans->count() }})</h3>

                @if($pendingLoans->isEmpty())
                    <p class="text-sm text-gray-500">Belum ada transaksi penyewaan aktif.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 text-gray-600 border-b">
                                <tr>
                                    <th class="p-3">Penyewa</th>
                                    <th class="p-3">Barang</th>
                                    <th class="p-3">Jadwal</th>
                                    <th class="p-3">Total Tagihan</th>
                                    <th class="p-3">Status</th>
                                    <th class="p-3">Aksi Admin</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($pendingLoans as $loan)
                                    <tr>
                                        <td class="p-3 font-medium">{{ $loan->user->name }}</td>
                                        <td class="p-3">{{ $loan->item->name }}</td>
                                        <td class="p-3 text-xs">{{ $loan->start_date }} s/d {{ $loan->end_date }}</td>
                                        <td class="p-3">Rp {{ number_format($loan->total_price, 0, ',', '.') }}</td>
                                        <td class="p-3 capitalize font-semibold">{{ str_replace('_', ' ', $loan->status) }}</td>
                                        <td class="p-3 flex gap-2">
                                            @if($loan->status === 'menunggu_persetujuan')
                                                <form action="{{ route('admin.update.loan', $loan) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="status" value="disetujui">
                                                    <button class="bg-emerald-600 text-white text-xs px-3 py-1 rounded">Setujui</button>
                                                </form>
                                                <form action="{{ route('admin.update.loan', $loan) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="status" value="ditolak">
                                                    <button class="bg-red-600 text-white text-xs px-3 py-1 rounded">Tolak</button>
                                                </form>
                                            @elseif($loan->status === 'disetujui')
                                                <form action="{{ route('admin.update.loan', $loan) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="status" value="sedang_disewa">
                                                    <button class="bg-blue-600 text-white text-xs px-3 py-1 rounded">Barang Diserahkan</button>
                                                </form>
                                            @elseif($loan->status === 'sedang_disewa')
                                                <form action="{{ route('admin.update.loan', $loan) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="status" value="selesai">
                                                    <button class="bg-indigo-600 text-white text-xs px-3 py-1 rounded">Selesai & Kembalikan</button>
                                                </form>
                                            @endif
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