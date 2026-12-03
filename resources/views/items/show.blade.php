<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $item->name }} - Rentara</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center space-x-2">
                <span class="bg-blue-600 text-white font-bold text-xl px-2.5 py-1 rounded-lg">R</span>
                <span class="font-bold text-xl text-blue-900">Rentara</span>
            </a>
            <a href="{{ route('home') }}" class="text-sm font-medium text-gray-600 hover:text-blue-600">&larr; Kembali ke Katalog</a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <!-- Kolom Kiri: Info Barang & Kalender Terblokir -->
            <div class="space-y-6">
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="h-64 bg-gray-200 flex items-center justify-center">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-gray-400">Foto {{ $item->name }}</span>
                        @endif
                    </div>
                    <div class="p-6">
                        <span class="text-xs font-semibold text-blue-600 uppercase">{{ $item->category->name }}</span>
                        <h1 class="text-2xl font-bold text-gray-900 mt-1">{{ $item->name }}</h1>
                        <p class="text-gray-600 text-sm mt-3">{{ $item->description }}</p>

                        <div class="mt-5 pt-4 border-t flex justify-between text-sm">
                            <div>
                                <span class="text-gray-500">Tarif Normal:</span>
                                <p class="font-bold text-lg text-blue-700">Rp {{ number_format($item->price_per_day, 0, ',', '.') }} / hari</p>
                            </div>
                            <div>
                                <span class="text-gray-500">Deposit Jaminan:</span>
                                <p class="font-bold text-lg text-gray-800">Rp {{ number_format($item->deposit, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info Jadwal Terblokir -->
                <div class="bg-white p-6 rounded-xl shadow-sm">
                    <h3 class="font-bold text-gray-900 mb-2">Kalender Ketersediaan</h3>
                    <p class="text-xs text-gray-500 mb-3">Tanggal di bawah ini sudah dipesan dan otomatis terblokir:</p>

                    @if($bookedLoans->isEmpty())
                        <p class="text-sm text-emerald-700 bg-emerald-50 p-3 rounded-lg">
                            Semua tanggal ke depan masih tersedia!
                        </p>
                    @else
                        <ul class="space-y-2 text-sm">
                            @foreach($bookedLoans as $b)
                                <li class="bg-red-50 text-red-700 px-3 py-2 rounded-lg flex justify-between">
                                    <span>{{ \Carbon\Carbon::parse($b->start_date)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($b->end_date)->format('d M Y') }}</span>
                                    <span class="text-xs font-semibold uppercase">{{ str_replace('_', ' ', $b->status) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <!-- Kolom Kanan: Form Sewa & Penghitung Biaya -->
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Formulir Penyewaan</h2>

                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @guest
                    <div class="bg-amber-50 border border-amber-200 p-4 rounded-lg text-sm text-amber-900">
                        Silakan <a href="{{ route('login') }}" class="font-bold underline">Masuk</a> atau <a href="{{ route('register') }}" class="font-bold underline">Daftar akun</a> terlebih dahulu untuk menyewa barang ini.
                    </div>
                @else
                    @if(auth()->user()->ktp_status !== 'terverifikasi')
                        <div class="bg-amber-50 border border-amber-300 p-4 rounded-lg text-sm text-amber-900 mb-4">
                            Status KTP Anda saat ini: <strong>{{ ucfirst(auth()->user()->ktp_status) }}</strong>.
                            Anda wajib menyelesaikan <a href="{{ route('verification.index') }}" class="font-bold underline text-blue-700">Verifikasi KTP</a> sebelum bisa menyewa.
                        </div>
                    @endif

                    @php
                        $isStudent = auth()->user()->student_status === 'terverifikasi';
                        $goodScore = auth()->user()->trust_score >= 90;
                    @endphp

                    @if($isStudent)
                        <div class="bg-indigo-50 border border-indigo-200 text-indigo-800 text-xs p-3 rounded-lg mb-4">
                            🎓 <strong>Keistimewaan Mahasiswa Aktif:</strong> Anda mendapatkan diskon sewa <strong>15%</strong> {{ $goodScore ? '& keringanan deposit 20%' : '' }}!
                        </div>
                    @endif

                    <form action="{{ route('loans.store', $item) }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                                <input type="date" id="start_date" name="start_date" min="{{ date('Y-m-d') }}" value="{{ old('start_date', date('Y-m-d')) }}" required
                                       class="mt-1 block w-full border-gray-300 rounded-lg text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggal Selesai (Maks. 7 hari)</label>
                                <input type="date" id="end_date" name="end_date" min="{{ date('Y-m-d') }}" value="{{ old('end_date', date('Y-m-d')) }}" required
                                       class="mt-1 block w-full border-gray-300 rounded-lg text-sm">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Metode Pengambilan</label>
                            <select id="delivery_method" name="delivery_method" class="mt-1 block w-full border-gray-300 rounded-lg text-sm">
                                <option value="ambil_sendiri">Ambil Sendiri di Titik Serah-Terima (Gratis)</option>
                                <option value="diantar">Diantar Kurir Rentara (+Rp 15.000)</option>
                                <option value="gosend">GoSend / Kurir Instan (+Rp 20.000)</option>
                            </select>
                        </div>

                        <div id="address_box" class="hidden">
                            <label class="block text-sm font-medium text-gray-700">Alamat Pengantaran Lengkap</label>
                            <textarea name="delivery_address" rows="2" placeholder="Masukkan alamat kos/rumah atau titik temu kampus..." class="mt-1 block w-full border-gray-300 rounded-lg text-sm"></textarea>
                        </div>

                        <!-- Kotak Rincian Biaya Real-time -->
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span>Biaya Sewa (<span id="calc_days">1</span> hari)</span>
                                <span id="calc_base">Rp 0</span>
                            </div>
                            <div class="flex justify-between text-emerald-600">
                                <span>Diskon Mahasiswa (15%)</span>
                                <span id="calc_discount">- Rp 0</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Deposit Jaminan (Dikembalikan saat selesai)</span>
                                <span id="calc_deposit">Rp 0</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Ongkos Kirim</span>
                                <span id="calc_shipping">Rp 0</span>
                            </div>
                            <div class="border-t pt-2 flex justify-between font-bold text-base text-gray-900">
                                <span>Total Tagihan</span>
                                <span id="calc_total">Rp 0</span>
                            </div>
                            <div class="flex justify-between text-xs text-blue-700 font-semibold">
                                <span>DP Awal (50% saat pengajuan disetujui)</span>
                                <span id="calc_dp">Rp 0</span>
                            </div>
                        </div>

                        <!-- Kontrak Digital -->
                        <div class="bg-blue-50/60 p-3 rounded-lg border border-blue-100 text-xs text-gray-700 space-y-2">
                            <p class="font-bold text-gray-900">Kontrak Sewa Digital Rentara:</p>
                            <p>1. Penyewa wajib mengembalikan barang sesuai jadwal. Keterlambatan dikenakan denda harian.</p>
                            <p>2. Kerusakan atau kehilangan barang menjadi tanggung jawab penyewa (dipotong dari deposit atau ganti rugi penuh).</p>
                            <label class="flex items-start gap-2 pt-1 cursor-pointer">
                                <input type="checkbox" name="contract_agreed" required class="mt-0.5 rounded border-gray-300 text-blue-600">
                                <span class="font-semibold text-gray-900">Saya telah membaca dan menyetujui kontrak sewa digital ini.</span>
                            </label>
                        </div>

                        <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2.5 rounded-lg hover:bg-blue-700 transition">
                            Ajukan Penyewaan Sekarang
                        </button>
                    </form>
                @endguest
            </div>

        </div>
    </main>

    <!-- Script Penghitung Biaya Langsung -->
    <script>
        const pricePerDay = {{ $item->price_per_day }};
        const rawDeposit = {{ $item->deposit }};
        const isStudent = {{ (auth()->check() && auth()->user()->student_status === 'terverifikasi') ? 'true' : 'false' }};
        const goodScore = {{ (auth()->check() && auth()->user()->trust_score >= 90) ? 'true' : 'false' }};

        const startInput = document.getElementById('start_date');
        const endInput = document.getElementById('end_date');
        const deliverySelect = document.getElementById('delivery_method');
        const addressBox = document.getElementById('address_box');

        function formatRp(num) {
            return 'Rp ' + num.toLocaleString('id-ID');
        }

        function calculateCost() {
            if (!startInput || !endInput) return;
            const start = new Date(startInput.value);
            const end = new Date(endInput.value);
            let days = Math.floor((end - start) / (1000 * 60 * 60 * 24)) + 1;
            if (isNaN(days) || days < 1) days = 1;

            const base = pricePerDay * days;
            const discount = isStudent ? Math.round(base * 0.15) : 0;
            const deposit = (isStudent && goodScore) ? Math.round(rawDeposit * 0.8) : rawDeposit;

            let shipping = 0;
            if (deliverySelect.value === 'diantar') shipping = 15000;
            if (deliverySelect.value === 'gosend') shipping = 20000;

            addressBox.classList.toggle('hidden', deliverySelect.value === 'ambil_sendiri');

            const total = (base - discount) + deposit + shipping;
            const dp = Math.round(total * 0.5);

            document.getElementById('calc_days').innerText = days;
            document.getElementById('calc_base').innerText = formatRp(base);
            document.getElementById('calc_discount').innerText = '- ' + formatRp(discount);
            document.getElementById('calc_deposit').innerText = formatRp(deposit);
            document.getElementById('calc_shipping').innerText = formatRp(shipping);
            document.getElementById('calc_total').innerText = formatRp(total);
            document.getElementById('calc_dp').innerText = formatRp(dp);
        }

        if (startInput) {
            startInput.addEventListener('change', calculateCost);
            endInput.addEventListener('change', calculateCost);
            deliverySelect.addEventListener('change', calculateCost);
            calculateCost();
        }
    </script>
</body>
</html>