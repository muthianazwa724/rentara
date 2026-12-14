<x-app-layout>
    <!-- Leaflet CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <div class="pb-16">

        <!-- Hero Banner -->
        <div class="relative overflow-hidden bg-slate-950 text-white pt-10 pb-20">
            <div class="absolute -top-24 -left-16 w-72 h-72 bg-emerald-500/30 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute top-0 right-0 w-72 h-72 bg-indigo-600/35 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <span class="inline-flex items-center gap-2 bg-white/10 border border-white/15 text-emerald-300 text-xs font-extrabold px-4 py-1.5 rounded-full mb-3">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                    Cuan dari Barang Nganggur 💸
                </span>
                <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight">
                    Sewakan Barang Milikmu ✨
                </h1>
                <p class="text-slate-300 text-xs sm:text-sm max-w-xl mx-auto mt-2 leading-relaxed">
                    Punya kamera, tenda camping, atau kebaya wisuda yang jarang dipakai? Daftarkan sekarang dan dapatkan penghasilan tambahan dengan aman di Rentara!
                </p>
            </div>
        </div>

        <!-- Form Card (Mengambang di Atas Hero) -->
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-10">

            @if ($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 px-5 py-4 rounded-2xl mb-5 text-xs font-medium shadow-md">
                    <p class="font-extrabold mb-1">⚠️ Ups, ada beberapa data yang perlu diperbaiki:</p>
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('user.items.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Step 1: Informasi & Harga Barang -->
                <div class="bg-white/95 backdrop-blur-xl p-6 sm:p-8 rounded-3xl shadow-xl shadow-slate-900/5 border border-slate-200/80 space-y-5">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                        <span class="w-8 h-8 rounded-xl bg-indigo-600 text-white font-extrabold text-sm flex items-center justify-center shadow-sm">1</span>
                        <div>
                            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Detail & Tarif Barang</h2>
                            <p class="text-xs text-slate-500">Isi nama, kategori, tarif sewa harian, dan jumlah stok yang siap disewakan</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">Nama Barang</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Kamera Canon EOS M50 / Kebaya Wisuda Modern" required
                               class="block w-full bg-slate-50 border-slate-200 rounded-2xl text-sm font-semibold px-4 py-3 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">🏷️ Kategori</label>
                            <select name="category_id" required
                                    class="block w-full bg-slate-50 border-slate-200 rounded-2xl text-sm font-semibold text-slate-800 py-3 px-4 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">💰 Tarif / Hari (Rp)</label>
                            <input type="number" name="price_per_day" value="{{ old('price_per_day') }}" placeholder="35000" required
                                   class="block w-full bg-slate-50 border-slate-200 rounded-2xl text-sm font-extrabold text-emerald-700 px-4 py-3 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                        </div>

                        <div>
                            <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">📦 Stok Tersedia (Unit)</label>
                            <input type="number" name="stock" value="{{ old('stock', 1) }}" min="1" max="100" required
                                   class="block w-full bg-indigo-50/70 border-indigo-200 rounded-2xl text-sm font-extrabold text-indigo-700 px-4 py-3 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">📝 Deskripsi & Kelengkapan Barang</label>
                        <textarea name="description" rows="3" placeholder="Jelaskan kondisi barang, kelengkapan aksesoris, ukuran, atau aturan pemakaian..."
                                  class="block w-full bg-slate-50 border-slate-200 rounded-2xl text-sm font-medium p-4 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">{{ old('description') }}</textarea>
                    </div>
                </div>

                <!-- Step 2: Rekening Pencairan Dana -->
                <div class="bg-white/95 backdrop-blur-xl p-6 sm:p-8 rounded-3xl shadow-xl shadow-slate-900/5 border border-slate-200/80 space-y-5">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                        <span class="w-8 h-8 rounded-xl bg-emerald-600 text-white font-extrabold text-sm flex items-center justify-center shadow-sm">2</span>
                        <div>
                            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Rekening Pencairan Hasil Sewa 🏦</h2>
                            <p class="text-xs text-slate-500">Admin Rentara akan mentransfer pendapatan sewa kamu langsung ke rekening ini</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">Bank / E-Wallet</label>
                            <input type="text" name="bank_name" value="{{ old('bank_name', Auth::user()->bank_name) }}" placeholder="BCA / BRI / BSI / DANA" required
                                   class="block w-full bg-slate-50 border-slate-200 rounded-2xl text-sm font-semibold px-4 py-3 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">Nomor Rekening</label>
                            <input type="text" name="bank_account_number" value="{{ old('bank_account_number', Auth::user()->bank_account_number) }}" placeholder="Contoh: 1234567890" required
                                   class="block w-full bg-slate-50 border-slate-200 rounded-2xl text-sm font-bold px-4 py-3 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">Atas Nama</label>
                            <input type="text" name="bank_account_name" value="{{ old('bank_account_name', Auth::user()->bank_account_name ?? Auth::user()->name) }}" placeholder="Nama Pemilik Rekening" required
                                   class="block w-full bg-slate-50 border-slate-200 rounded-2xl text-sm font-semibold px-4 py-3 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                        </div>
                    </div>
                </div>

                <!-- Step 3: Lokasi Barang & Upload Foto -->
                <div class="bg-white/95 backdrop-blur-xl p-6 sm:p-8 rounded-3xl shadow-xl shadow-slate-900/5 border border-slate-200/80 space-y-6">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                        <span class="w-8 h-8 rounded-xl bg-fuchsia-600 text-white font-extrabold text-sm flex items-center justify-center shadow-sm">3</span>
                        <div>
                            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Lokasi Pengambilan & Foto Barang 📸</h2>
                            <p class="text-xs text-slate-500">Tentukan titik lokasi barang untuk hitung ongkir otomatis dan unggah foto terbaikmu</p>
                        </div>
                    </div>

                    <!-- Peta Pilih Lokasi Barang -->
                    <div class="space-y-2.5">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider">
                                📍 Titik Lokasi Pengambilan Barang (Klik / Geser Pin di Peta)
                            </label>
                            <button type="button" id="btn_gps_owner" class="self-start sm:self-auto text-xs bg-indigo-600 text-white font-bold px-3.5 py-1.5 rounded-full shadow-sm hover:bg-indigo-700 transition">
                                🎯 Gunakan Lokasi Saya (GPS)
                            </button>
                        </div>

                        <div id="owner_map" class="w-full h-64 rounded-2xl border border-slate-300 z-0 overflow-hidden shadow-inner"></div>
                        <input type="hidden" name="latitude" id="owner_lat" value="-0.9144720">
                        <input type="hidden" name="longitude" id="owner_lng" value="100.4582220">
                        <p class="text-[11px] font-semibold text-slate-500 bg-slate-50 px-3.5 py-2 rounded-xl border border-slate-200/70 inline-block" id="owner_coord_text">
                            📌 Koordinat terpilih: -0.914472, 100.458222
                        </p>
                    </div>

                    <!-- Upload Foto + Live Preview -->
                    <div class="bg-slate-50/80 border-2 border-dashed border-slate-300 hover:border-indigo-400 rounded-2xl p-5 transition">
                        <label class="block text-xs font-extrabold text-slate-800 uppercase tracking-wider mb-1">
                            🖼️ Foto Asli Barang (Wajib, Maks. 2MB)
                        </label>
                        <p class="text-[11px] text-slate-500 mb-3">Gunakan foto asli barang yang terang dan jelas agar cepat disetujui Admin.</p>

                        <input type="file" name="image" accept="image/*" required onchange="previewItemImage(this)"
                               class="block w-full text-xs text-slate-600 file:mr-3 file:py-2.5 file:px-5 file:rounded-full file:border-0 file:text-xs file:font-extrabold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 cursor-pointer">

                        <div id="item_preview_box" class="hidden mt-4">
                            <p class="text-[11px] font-bold text-indigo-600 mb-1.5">✨ Pratinjau Foto Barang:</p>
                            <img id="item_preview_img" class="w-full sm:w-64 h-44 object-cover rounded-2xl border border-slate-200 shadow-md" alt="Preview Foto Barang">
                        </div>
                    </div>

                    <!-- Tombol Submit -->
                    <div class="pt-2 flex flex-col sm:flex-row items-center justify-end gap-3">
                        <a href="{{ route('dashboard') }}" class="w-full sm:w-auto text-center px-6 py-3.5 rounded-2xl text-xs font-extrabold bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
                            Batal
                        </a>
                        <button type="submit" class="w-full sm:w-auto bg-gradient-to-r from-emerald-500 via-teal-500 to-indigo-600 text-white px-8 py-3.5 rounded-2xl text-sm font-extrabold shadow-lg shadow-emerald-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all">
                            🚀 Ajukan Barang ke Admin
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>

    <script>
        const defaultLat = -0.9144720;
        const defaultLng = 100.4582220;

        const map = L.map('owner_map').setView([defaultLat, defaultLng], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        const marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

        function updateOwnerPos(lat, lng) {
            document.getElementById('owner_lat').value = lat.toFixed(7);
            document.getElementById('owner_lng').value = lng.toFixed(7);
            document.getElementById('owner_coord_text').innerText = `📌 Koordinat terpilih: ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
        }

        map.on('click', function(e) {
            marker.setLatLng(e.latlng);
            updateOwnerPos(e.latlng.lat, e.latlng.lng);
        });

        marker.on('dragend', function() {
            const pos = marker.getLatLng();
            updateOwnerPos(pos.lat, pos.lng);
        });

        document.getElementById('btn_gps_owner').addEventListener('click', function() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    map.setView([lat, lng], 16);
                    marker.setLatLng([lat, lng]);
                    updateOwnerPos(lat, lng);
                });
            }
        });

        function previewItemImage(input) {
            const box = document.getElementById('item_preview_box');
            const img = document.getElementById('item_preview_img');
            if (input.files && input.files[0] && box && img) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    img.src = e.target.result;
                    box.classList.remove('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</x-app-layout>