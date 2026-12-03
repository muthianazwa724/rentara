<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Sewakan Barang Milik Anda
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <p class="text-sm text-gray-500 mb-6">
                    Isi detail barang yang ingin Anda sewakan. Admin akan memeriksa kelayakan barang sebelum tampil di katalog utama.
                </p>

                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('user.items.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Barang</label>
                        <input type="text" name="name" placeholder="Contoh: Tripod Takara / Kebaya Wisuda" required class="mt-1 block w-full border-gray-300 rounded-lg">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kategori</label>
                        <select name="category_id" required class="mt-1 block w-full border-gray-300 rounded-lg">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Harga Sewa per Hari (Rp)</label>
                            <input type="number" name="price_per_day" placeholder="35000" required class="mt-1 block w-full border-gray-300 rounded-lg">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nominal Deposit Jaminan (Rp)</label>
                            <input type="number" name="deposit" placeholder="50000" required class="mt-1 block w-full border-gray-300 rounded-lg">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Deskripsi & Kondisi Barang</label>
                        <textarea name="description" rows="3" placeholder="Jelaskan kelengkapan, ukuran, atau aturan pemakaian..." class="mt-1 block w-full border-gray-300 rounded-lg"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Foto Asli Barang (Wajib, Maks. 2MB)</label>
                        <input type="file" name="image" accept="image/*" required class="mt-1 block w-full text-sm text-gray-500">
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" name="is_student_special" id="is_student_special" class="rounded border-gray-300 text-blue-600">
                        <label for="is_student_special" class="ml-2 text-sm text-gray-700">Cocok untuk kebutuhan mahasiswa (Sidang / Wisuda / Kampus)</label>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg text-sm font-bold hover:bg-blue-700">
                            Ajukan Barang ke Admin
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>