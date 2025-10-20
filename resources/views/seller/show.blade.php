<x-app-layout>
    <div class="p-8 text-white space-y-8">

        <!-- HEADER -->
        <div class="bg-gray-900 border border-gray-800 shadow-lg rounded-2xl p-6">
            <h1 class="text-2xl font-bold mb-1 flex items-center gap-2">
                📦 Detail Pesanan
            </h1>
            <p class="text-sm text-gray-400">
                Lihat informasi lengkap tentang pesanan pelangganmu di sini.
            </p>
        </div>

        <!-- DETAIL CARD -->
        <div class="bg-gray-900 border border-gray-800 shadow-lg rounded-2xl p-6 md:flex md:gap-8">

            <!-- GAMBAR PRODUK -->
            <div class="md:w-1/3 w-full mb-6 md:mb-0">
                <div class="w-full aspect-square bg-gray-800 border border-gray-700 rounded-xl overflow-hidden flex items-center justify-center">
                    @if ($order->produk && $order->produk->gambar)
                        <img src="{{ asset('storage/' . $order->produk->gambar) }}" 
                             alt="{{ $order->produk->nama }}" 
                             class="object-cover w-full h-full">
                    @else
                        <span class="text-gray-500 text-sm">Tidak ada gambar</span>
                    @endif
                </div>
            </div>

            <!-- INFORMASI PESANAN -->
            <div class="flex-1 space-y-6">

                <!-- PRODUK -->
                <div class="border-b border-gray-800 pb-4">
                    <h2 class="text-xl font-bold text-white">
                        {{ $order->produk->nama ?? 'Produk tidak ditemukan' }}
                    </h2>
                    <p class="text-gray-400 text-sm mt-1">
                        {{ $order->jumlah }} pcs • 
                        <span class="text-green-400 font-semibold">
                            Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                        </span>
                    </p>
                    <div class="mt-3">
                        <span class="px-3 py-1 text-xs font-semibold border rounded-full
                            @switch($order->status)
                                @case('Pending') text-orange-400 bg-orange-900/30 border-orange-700 @break
                                @case('Diproses') text-blue-400 bg-blue-900/30 border-blue-700 @break
                                @case('Dikirim') text-yellow-400 bg-yellow-900/30 border-yellow-700 @break
                                @case('Selesai') text-green-400 bg-green-900/30 border-green-700 @break
                                @case('Dibatalkan') text-red-400 bg-red-900/30 border-red-700 @break
                                @default text-gray-400 bg-gray-800 border-gray-600
                            @endswitch">
                            {{ $order->status }}
                        </span>
                    </div>
                </div>

                <!-- INFORMASI PEMESAN -->
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-400 text-sm">Nama Pemesan</span>
                        <span class="text-white font-medium text-sm">{{ $order->nama_pemesan }}</span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-gray-400 text-sm">Alamat</span>
                        <span class="text-white font-medium text-sm text-right max-w-xs break-words">{{ $order->alamat }}</span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-gray-400 text-sm">Kurir Pengiriman</span>
                        <span class="text-white font-medium text-sm">{{ $order->kurir }}</span>
                    </div>
                </div>

                <!-- PEMBAYARAN -->
                <div class="pt-4 border-t border-gray-800 space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-400 text-sm">Metode Pembayaran</span>
                        <span class="text-white font-medium text-sm">{{ $order->metode_pembayaran }}</span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-gray-400 text-sm">Total Harga</span>
                        <span class="text-green-400 font-semibold text-sm">
                            Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <!-- AKSI -->
                <div class="pt-6 flex justify-between items-center flex-wrap gap-3">
                    
                    <!-- Tombol Kembali -->
                    <a href="/pesanan"
                       class="inline-flex items-center gap-2 px-5 py-2 text-sm font-semibold text-gray-200 
                              bg-gray-800 border border-gray-700 rounded-lg hover:bg-gray-700 transition">
                        ← Kembali
                    </a>

                    <!-- Ubah Status -->
                    <form action="{{ route('pesanan.update', $order->id) }}" method="POST" class="flex flex-wrap gap-2">
                        @csrf
                        @method('PUT')

                        <button type="submit" name="status" value="Pending"
                            class="px-3 py-1.5 text-xs font-semibold text-amber-100 bg-amber-600 
                                   hover:bg-amber-700 rounded-lg transition">
                            Pending
                        </button>

                        <button type="submit" name="status" value="Diproses"
                            class="px-3 py-1.5 text-xs font-semibold text-blue-100 bg-blue-600 
                                   hover:bg-blue-700 rounded-lg transition">
                            Diproses
                        </button>

                        <button type="submit" name="status" value="Dikirim"
                            class="px-3 py-1.5 text-xs font-semibold text-yellow-100 bg-yellow-600 
                                   hover:bg-yellow-700 rounded-lg transition">
                            Dikirim
                        </button>

                        <button type="submit" name="status" value="Selesai"
                            class="px-3 py-1.5 text-xs font-semibold text-green-100 bg-green-600 
                                   hover:bg-green-700 rounded-lg transition">
                            Selesai
                        </button>

                        <button type="submit" name="status" value="Dibatalkan"
                            class="px-3 py-1.5 text-xs font-semibold text-red-100 bg-red-600 
                                   hover:bg-red-700 rounded-lg transition">
                            Dibatalkan
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
