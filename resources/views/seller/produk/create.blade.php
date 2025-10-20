<x-app-layout>
    <div class="p-10 text-white max-w-4xl mx-auto">
        <!-- CARD FORM -->
        <div class="bg-gray-900 border border-gray-800 shadow-lg rounded-2xl p-8">
            <!-- HEADER -->
            <h1 class="text-2xl font-bold mb-2">🛒 Tambah Produk Baru</h1>
            <p class="text-gray-400 mb-8 text-sm">
                Lengkapi informasi produkmu dengan benar agar tampil menarik di mata pembeli ✨
            </p>

            <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- NAMA PRODUK -->
                <div>
                    <label for="nama" class="block text-sm font-medium mb-1">Nama Produk</label>
                    <input 
                        type="text"  
                        name="nama" 
                        id="nama"
                        class="w-full rounded-lg border border-gray-700 bg-gray-800 text-white px-4 py-2.5 
                               focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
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
                        id="harga"
                        class="w-full rounded-lg border border-gray-700 bg-gray-800 text-white px-4 py-2.5 
                               focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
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
                        id="stok"
                        class="w-full rounded-lg border border-gray-700 bg-gray-800 text-white px-4 py-2.5 
                               focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                        placeholder="Masukkan jumlah stok tersedia"
                        min="1"
                        required
                    />
                </div>

                <!-- STATUS PRODUK -->
                <div>
                    <label for="status" class="block text-sm font-medium mb-2">Status Produk</label>
                    <div class="flex flex-wrap gap-4">
                        <label class="flex items-center gap-2 px-4 py-2 border border-gray-700 bg-gray-800 
                                       rounded-lg cursor-pointer hover:border-green-500 transition">
                            <input type="radio" name="status" value="aktif" 
                                   class="w-4 h-4 text-green-500 focus:ring-green-400" required />
                            <span class="text-sm">Aktif</span>
                        </label>
                        <label class="flex items-center gap-2 px-4 py-2 border border-gray-700 bg-gray-800 
                                       rounded-lg cursor-pointer hover:border-red-500 transition">
                            <input type="radio" name="status" value="nonaktif" 
                                   class="w-4 h-4 text-red-500 focus:ring-red-400" required />
                            <span class="text-sm">Nonaktif</span>
                        </label>
                    </div>
                </div>

                <!-- DESKRIPSI PRODUK -->
                <div>
                    <label for="deskripsi" class="block text-sm font-medium mb-1">Deskripsi Produk</label>
                    <textarea 
                        name="deskripsi" 
                        id="deskripsi"
                        rows="3"
                        class="w-full rounded-lg border border-gray-700 bg-gray-800 text-white px-4 py-2.5 
                               focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                        placeholder="Tulis deskripsi produk yang menarik agar pembeli lebih yakin..."
                        required
                    ></textarea>
                </div>

                <!-- GAMBAR PRODUK -->
                <div>
                    <label for="gambar" class="block text-sm font-medium mb-2">Foto Produk</label>

                    <input 
                        type="file" 
                        name="gambar" 
                        id="gambarInput"
                        accept="image/*"
                        class="w-full rounded-lg border border-gray-700 bg-gray-800 text-gray-300 px-4 py-2.5 
                               file:bg-gray-700 file:border-0 file:rounded-lg file:text-sm file:text-white 
                               file:px-4 file:py-2 file:mr-3 hover:file:bg-blue-600 transition"
                        required
                    />
                    <p class="text-xs text-gray-500 mt-1">Format gambar: JPG, PNG, atau WEBP (maks. 2MB)</p>

                    <!-- Preview Gambar -->
                    <div class="mt-4 hidden" id="previewContainer">
                        <p class="text-xs text-gray-500 mb-2">Preview gambar:</p>
                        <img id="previewImage" 
                             class="w-36 h-36 object-cover rounded-lg border border-gray-700 shadow-sm" 
                             alt="Preview Gambar">
                    </div>
                </div>

                <!-- TOMBOL AKSI -->
                <div class="flex justify-end gap-3 pt-4">
                    <a 
                        href="/seller" 
                        class="px-6 py-2.5 bg-gray-700 hover:bg-gray-600 rounded-lg text-white text-sm 
                               font-medium transition-all"
                    >
                        Kembali
                    </a>

                    <button 
                        type="submit" 
                        class="px-6 py-2.5 bg-green-600 hover:bg-green-700 rounded-lg text-white text-sm 
                               font-semibold shadow-md transition-all"
                    >
                        Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script Live Preview Gambar -->
    <script>
        const inputGambar = document.getElementById('gambarInput');
        const previewImage = document.getElementById('previewImage');
        const previewContainer = document.getElementById('previewContainer');

        inputGambar.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    previewImage.src = event.target.result;
                    previewContainer.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                previewContainer.classList.add('hidden');
            }
        });
    </script>
</x-app-layout>
