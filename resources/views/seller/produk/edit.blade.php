<x-app-layout>
    <div class="p-10 text-white max-w-4xl mx-auto">
        <!-- CARD FORM -->
        <div class="bg-gray-900 border border-gray-800 shadow-lg rounded-2xl p-8">
            <!-- HEADER -->
            <h1 class="text-2xl font-bold mb-2">🛠️ Edit Produk</h1>
            <p class="text-gray-400 mb-8 text-sm">
                Perbarui informasi produkmu di sini agar tetap menarik dan relevan ✨
            </p>

            <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- NAMA PRODUK -->
                <div>
                    <label for="nama" class="block text-sm font-medium mb-1">Nama Produk</label>
                    <input
                        type="text"
                        name="nama"
                        value="{{ old('nama', $produk['nama']) }}"
                        class="w-full rounded-lg border border-gray-700 bg-gray-800 text-white px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                        placeholder="Contoh: Hoodie Oversize Hitam"
                        required
                    />
                </div>

                <!-- HARGA PRODUK -->
                <div>
                    <label for="harga" class="block text-sm font-medium mb-1">Harga Produk</label>
                    <input
                        type="number"
                        name="harga"
                        value="{{ old('harga', $produk['harga']) }}"
                        class="w-full rounded-lg border border-gray-700 bg-gray-800 text-white px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                        placeholder="Masukkan harga dalam Rupiah"
                        required
                    />
                </div>

                <!-- STOK PRODUK -->
                <div>
                    <label for="stok" class="block text-sm font-medium mb-1">Stok Produk</label>
                    <input
                        type="number"
                        name="stok"
                        value="{{ old('stok', $produk['stok']) }}"
                        class="w-full rounded-lg border border-gray-700 bg-gray-800 text-white px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                        placeholder="Masukkan jumlah stok tersedia"
                        min="1"
                        required
                    />
                </div>

                <!-- STATUS PRODUK -->
                <div>
                    <label for="status" class="block text-sm font-medium mb-1">Status Produk</label>
                    <select
                        name="status"
                        id="status"
                        class="w-full rounded-lg border border-gray-700 bg-gray-800 text-white px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:outline-none transition"
                        required
                    >
                        <option value="aktif" {{ old('status', $produk['status']) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status', $produk['status']) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <!-- DESKRIPSI PRODUK -->
                <div>
                    <label for="deskripsi" class="block text-sm font-medium mb-1">Deskripsi Produk</label>
                    <textarea
                        name="deskripsi"
                        rows="3"
                        class="w-full rounded-lg border border-gray-700 bg-gray-800 text-white px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                        placeholder="Tulis deskripsi produk yang menarik agar pembeli lebih yakin..."
                        required
                    >{{ old('deskripsi', $produk['deskripsi']) }}</textarea>
                </div>

                <!-- GAMBAR PRODUK -->
                <div>
                    <label for="gambar" class="block text-sm font-medium mb-2">Foto Produk</label>

                    <input
                        type="file"
                        name="gambar"
                        id="gambarInput"
                        accept="image/*"
                        class="w-full rounded-lg border border-gray-700 bg-gray-800 text-gray-300 px-4 py-2.5 file:bg-gray-700 file:border-0 file:rounded-lg file:text-sm file:text-white file:px-4 file:py-2 file:mr-3 hover:file:bg-blue-600 transition"
                    />

                    <div class="mt-4">
                        <p class="text-xs text-gray-500 mb-2">Preview gambar saat ini:</p>
                        <img
                            id="previewImage"
                            src="{{ asset('storage/' . $produk->gambar) }}"
                            alt="Gambar Produk"
                            class="w-36 h-36 object-cover rounded-lg border border-gray-700 shadow-sm"
                        >
                    </div>
                </div>

                <!-- TOMBOL AKSI -->
                <div class="flex justify-end gap-3 pt-6">
                    <a
                        href="/seller"
                        class="px-6 py-2.5 bg-gray-700 hover:bg-gray-600 rounded-lg text-white text-sm font-medium transition-all"
                    >
                        Kembali
                    </a>

                    <button
                        type="submit"
                        class="px-6 py-2.5 bg-green-600 hover:bg-green-700 rounded-lg text-white text-sm font-semibold shadow-md transition-all"
                    >
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script Live Preview Gambar -->
    <script>
        const inputGambar = document.getElementById('gambarInput');
        const previewImage = document.getElementById('previewImage');

        inputGambar.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    previewImage.src = event.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</x-app-layout>
