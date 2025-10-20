<x-app-layout>
    <div class="min-h-screen bg-gray-900 p-10">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-10 text-white">

            <!-- KIRI: Gambar + Detail Produk -->
            <div class="space-y-6">
                <!-- Card Gambar -->
                <div class="p-6 rounded-2xl bg-gray-800 border border-gray-700 shadow-xl hover:shadow-green-500/20 transition">
                    <img src="{{ asset('storage/' . $produk->gambar) }}" 
                        alt="{{ $produk->nama }}"
                        class="w-full h-80 object-cover rounded-lg">
                </div>

                <!-- Card Detail Produk -->
                <div class="p-6 rounded-2xl bg-gray-800 border border-gray-700 shadow-lg space-y-6">
                    <div class="flex justify-between items-center border-b border-gray-700 pb-3">
                        <h1 class="font-bold text-3xl tracking-wide">{{ $produk->nama }}</h1>
                        <h1 class="font-bold text-2xl text-green-400">Rp {{ number_format($produk->harga, 0, ',', '.') }}</h1>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <h2 class="font-semibold text-lg mb-1 text-green-400">Deskripsi Barang</h2>
                            <p class="text-gray-300 leading-relaxed">{{ $produk->deskripsi }}</p>
                        </div>
                        <div class="text-right">
                            <h2 class="font-semibold text-lg mb-1 text-green-400">Stok Barang</h2>
                            <p class="text-gray-300 text-xl font-semibold">{{ $produk->stok }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KANAN: Form Pembayaran -->
            <div class="p-8 rounded-2xl bg-gray-800 border border-gray-700 shadow-xl space-y-6">
                <h1 class="font-bold text-2xl text-center text-green-400 border-b border-gray-700 pb-4">
                    Form Pembayaran - <span class="text-white">Tokopedio</span>
                </h1>

                <form action="{{ route('dashboard.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    <input type="hidden" name="produks_id" value="{{ $produk->id }}">
                    <input type="hidden" id="harga_produk" value="{{ $produk->harga }}">
                    <input type="hidden" id="stok_produk" value="{{ $produk->stok }}">

                    <!-- Nama Pemesan -->
                    <div>
                        <label for="nama_pemesan" class="block mb-2 font-semibold">Nama Pemesan</label>
                        <input type="text" name="nama_pemesan" value="{{ Auth::user()->name }}" readonly
                            class="w-full rounded-lg border border-gray-600 bg-gray-100 text-gray-800 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-400" />
                    </div>

                    <!-- Alamat -->
                    <div>
                        <label for="alamat" class="block mb-2 font-semibold">Alamat</label>
                        <input type="text" name="alamat" placeholder="Masukkan alamat pengiriman..."
                            class="w-full rounded-lg border border-gray-600 bg-gray-100 text-gray-800 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-400" />
                    </div>

                    <!-- Jumlah Barang -->
                    <div>
                        <label for="jumlah" class="block mb-2 font-semibold">Jumlah Barang</label>
                        <input 
                            type="number" 
                            name="jumlah" 
                            id="jumlah"
                            value="1"
                            min="1"
                            max="{{ $produk->stok }}"
                            class="w-full rounded-lg border border-gray-600 bg-gray-100 text-gray-800 px-3 py-2 
                                focus:outline-none focus:ring-2 focus:ring-green-400 transition" 
                        />
                        <p id="warning" class="text-red-400 text-sm mt-1 hidden">Jumlah melebihi stok!</p>
                    </div>

                    <!-- Kurir -->
                    <div>
                        <label for="kurir" class="block mb-2 font-semibold">Pilih Kurir</label>
                        <select name="kurir" id="kurir" 
                            class="w-full rounded-lg border border-gray-600 bg-gray-100 text-gray-800 px-3 py-2 focus:ring-2 focus:ring-green-400">
                            <option value="" disabled selected>Pilih kurir pengiriman</option>
                            <option value="JNE">JNE</option>
                            <option value="JNT">J&T</option>
                            <option value="POS">POS Indonesia</option>
                        </select>
                    </div>

                    <!-- Metode Pembayaran -->
                    <div>
                        <label for="metode_pembayaran" class="block mb-2 font-semibold">Metode Pembayaran</label>
                        <select name="metode_pembayaran" id="metode_pembayaran" 
                            class="w-full rounded-lg border border-gray-600 bg-gray-100 text-gray-800 px-3 py-2 focus:ring-2 focus:ring-green-400">
                            <option value="" disabled selected>Pilih metode pembayaran</option>
                            <option value="COD">COD</option>
                            <option value="Transfer">Transfer</option>
                        </select>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex justify-between items-center pt-6">
                        <!-- Total Harga -->
                        <button type="button" id="totalHargaBtn" disabled
                            class="px-6 py-2 bg-green-700/30 text-green-300 font-semibold rounded-lg border border-green-500/30 cursor-default shadow-md">
                            Total: Rp {{ number_format($produk->harga, 0, ',', '.') }}
                        </button>

                        <!-- Tombol -->
                        <div class="flex gap-4">
                            <a href="/dashboard"
                                class="px-6 py-2 bg-gray-700 text-white font-medium rounded-lg border border-gray-600 hover:bg-gray-600 hover:border-gray-500 transition">
                                Kembali
                            </a>
                            <button type="submit"
                                class="px-6 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                                Beli Sekarang
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- SCRIPT UNTUK UPDATE TOTAL HARGA & BATAS STOK -->
    <script>
        const jumlahInput = document.getElementById('jumlah');
        const hargaProduk = parseInt(document.getElementById('harga_produk').value);
        const stokProduk = parseInt(document.getElementById('stok_produk').value);
        const totalBtn = document.getElementById('totalHargaBtn');
        const warning = document.getElementById('warning');

        jumlahInput.addEventListener('input', function () {
            let jumlah = parseInt(jumlahInput.value) || 1;

            if (jumlah > stokProduk) {
                jumlah = stokProduk;
                jumlahInput.value = stokProduk;
                warning.classList.remove('hidden');
            } else {
                warning.classList.add('hidden');
            }

            const total = jumlah * hargaProduk;
            totalBtn.textContent = 'Total: Rp ' + total.toLocaleString('id-ID');
        });
    </script>
</x-app-layout>
        