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

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Bagian 1: Kelola Diskon Event -->
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <h3 class="text-lg font-bold text-gray-900 mb-4">1. Kelola Diskon Event ({{ $events->count() }})</h3>

                <form action="{{ route('admin.events.store') }}" method="POST" class="flex flex-col sm:flex-row gap-3 mb-5">
                    @csrf
                    <input type="text" name="name" placeholder="Nama Event (misal: Promo Wisuda Periode I)" required
                           class="flex-1 border-gray-300 rounded-lg text-sm">
                    <input type="number" name="discount_percent" min="1" max="100" placeholder="Diskon (%)" required
                           class="w-full sm:w-36 border-gray-300 rounded-lg text-sm">
                    <button type="submit" class="bg-indigo-600 text-white text-sm font-semibold px-5 py-2 rounded-lg hover:bg-indigo-700">
                        + Tambah Event
                    </button>
                </form>

                @if($events->isEmpty())
                    <p class="text-sm text-gray-500">Belum ada diskon event yang aktif.</p>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($events as $event)
                            <div class="border border-indigo-100 bg-indigo-50/40 rounded-lg p-3.5 flex items-center justify-between">
                                <div>
                                    <p class="font-bold text-gray-900 text-sm">{{ $event->name }}</p>
                                    <p class="text-xs font-semibold text-indigo-700">Potongan {{ $event->discount_percent }}%</p>
                                </div>
                                <form action="{{ route('admin.events.destroy', $event) }}" method="POST" onsubmit="return confirm('Hapus diskon event ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 text-white text-xs px-2.5 py-1 rounded hover:bg-red-700">Hapus</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Bagian 2: Persetujuan KTP & KRS Pengguna -->
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <h3 class="text-lg font-bold text-gray-900 mb-4">2. Verifikasi Identitas (KTP & KRS) ({{ $usersToVerify->count() }})</h3>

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

            <!-- Bagian 3: Persetujuan Barang Baru dari User -->
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <h3 class="text-lg font-bold text-gray-900 mb-4">3. Pengajuan Barang Sewaan dari User ({{ $pendingItems->count() }})</h3>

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
                                            Tarif: <strong>Rp {{ number_format($item->price_per_day, 0, ',', '.') }}/hari</strong>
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

            <!-- Bagian 4: Persetujuan & Kelola Transaksi Sewa -->
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <h3 class="text-lg font-bold text-gray-900 mb-4">4. Transaksi Penyewaan Aktif ({{ $pendingLoans->count() }})</h3>

                @if($pendingLoans->isEmpty())
                    <p class="text-sm text-gray-500">Belum ada transaksi penyewaan aktif.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 text-gray-600 border-b">
                                <tr>
                                    <th class="p-3">Penyewa</th>
                                    <th class="p-3">Barang</th>
                                    <th class="p-3">Jadwal & Pengiriman</th>
                                    <th class="p-3">Total & Bukti Bayar</th>
                                    <th class="p-3">Status</th>
                                    <th class="p-3">Aksi Admin</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($pendingLoans as $loan)
                                    <tr>
                                        <td class="p-3 font-medium">{{ $loan->user->name }}</td>
                                        <td class="p-3">{{ $loan->item->name }}</td>
                                        <td class="p-3 text-xs">
                                            <div>{{ $loan->start_date }} s/d {{ $loan->end_date }}</div>
                                            <div class="text-gray-500 capitalize">
                                                {{ str_replace('_', ' ', $loan->delivery_method) }}
                                                @if($loan->delivery_method === 'diantar')
                                                    ({{ $loan->distance_km }} km - Rp {{ number_format($loan->shipping_cost, 0, ',', '.') }})
                                                @endif
                                            </div>
                                        </td>
                                        <td class="p-3 text-xs">
                                            <div class="font-bold">Rp {{ number_format($loan->total_price, 0, ',', '.') }}</div>
                                            <div class="uppercase text-indigo-600 font-semibold">{{ $loan->payment_method }}</div>
                                            @if($loan->payment_proof)
                                                <a href="{{ asset('storage/' . $loan->payment_proof) }}" target="_blank" class="text-blue-600 underline">Lihat Bukti Bayar</a>
                                            @endif
                                        </td>
                                        <td class="p-3 capitalize font-semibold text-xs">{{ str_replace('_', ' ', $loan->status) }}</td>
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

            <!-- Bagian 5: Semua Barang Terdaftar (Kelola & Hapus) -->
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <h3 class="text-lg font-bold text-gray-900 mb-4">5. Semua Barang Terdaftar ({{ $allItems->count() }})</h3>

                @if($allItems->isEmpty())
                    <p class="text-sm text-gray-500">Belum ada barang yang terdaftar.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 text-gray-600 border-b">
                                <tr>
                                    <th class="p-3">Nama Barang</th>
                                    <th class="p-3">Pemilik</th>
                                    <th class="p-3">Kategori</th>
                                    <th class="p-3">Tarif/Hari</th>
                                    <th class="p-3">Status</th>
                                    <th class="p-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($allItems as $item)
                                    <tr>
                                        <td class="p-3 font-medium">{{ $item->name }}</td>
                                        <td class="p-3">{{ $item->owner->name ?? 'Sistem' }}</td>
                                        <td class="p-3">{{ $item->category->name }}</td>
                                        <td class="p-3">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}</td>
                                        <td class="p-3 capitalize">{{ str_replace('_', ' ', $item->status) }}</td>
                                        <td class="p-3">
                                            <form action="{{ route('admin.items.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus barang ini secara permanen?');">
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