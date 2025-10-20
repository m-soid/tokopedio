<x-app-layout>
    <div class="p-8 text-white space-y-10">

        <!-- GREETING -->
        <div class="bg-gray-900 border border-gray-800 rounded-xl shadow-lg p-6 flex flex-col gap-1">
            <h1 class="text-xl font-bold flex items-center gap-2">
                👋 Halo, {{ Auth::user()->name }}
            </h1>
            <p class="text-sm text-gray-400">
                Selamat datang kembali di <span class="text-blue-400 font-medium">Tokopedio Seller Panel</span>!  
                Kelola dan pantau semua pesanan pelangganmu dengan mudah 🚀
            </p>
        </div>

        <!-- ORDER LIST -->
        <div class="bg-gray-900 border border-gray-800 shadow-lg rounded-xl overflow-hidden">
            <!-- HEADER -->
            <div class="px-6 py-5 border-b border-gray-800 flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-white tracking-wide">📦 Daftar Pesanan</h2>
                    <p class="text-sm text-gray-400 mt-1">
                        Pantau status transaksi dan pengiriman produk pelangganmu di sini.
                    </p>
                </div>
                <div class="mt-3 sm:mt-0">
                    <span class="text-xs px-4 py-1 bg-blue-600/20 text-blue-400 rounded-full border border-blue-700 font-semibold">
                        Total: {{ count($order) }} pesanan
                    </span>
                </div>
            </div>

            <!-- TABLE -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-300">
                    <thead class="bg-gray-800/80 text-gray-300 uppercase text-xs font-semibold">
                        <tr>
                            <th class="px-6 py-3">Produk</th>
                            <th class="px-6 py-3">Jumlah</th>
                            <th class="px-6 py-3">Harga</th>
                            <th class="px-6 py-3">Pembayaran</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-800">
                        @forelse ($order as $o)
                            <tr class="hover:bg-gray-800/60 transition duration-300 ease-in-out">
                                
                                <!-- PRODUK -->
                                <td class="px-6 py-4 flex items-center gap-4">
                                    <div class="w-14 h-14 flex-shrink-0 rounded-lg overflow-hidden border border-gray-700">
                                        <img 
                                            src="{{ asset('storage/' . $o->produk->gambar) }}" 
                                            alt="{{ $o->produk->nama ?? 'Produk' }}" 
                                            class="w-full h-full object-cover"
                                        >
                                    </div>
                                    <div>
                                        <div class="font-semibold text-white text-sm">
                                            {{ $o->produk->nama ?? 'Produk tidak ditemukan' }}
                                        </div>
                                    </div>
                                </td>

                                <!-- JUMLAH -->
                                <td class="px-6 py-4 font-semibold text-white text-sm">
                                    {{ $o->jumlah }} pcs
                                </td>

                                <!-- HARGA -->
                                <td class="px-6 py-4 font-semibold text-green-400 text-sm">
                                    Rp {{ number_format($o->total_harga, 0, ',', '.') }}
                                </td>

                                <!-- PEMBAYARAN -->
                                <td class="px-6 py-4 font-semibold text-white text-sm">
                                    {{ $o->metode_pembayaran }}
                                </td>

                                <!-- STATUS -->
                                <td class="px-6 py-4">
                                    @php
                                        $statusColors = [
                                            'Pending' => 'text-orange-400 bg-orange-900/40 border-orange-700',
                                            'Diproses' => 'text-blue-400 bg-blue-900/40 border-blue-700',
                                            'Dikirim' => 'text-yellow-400 bg-yellow-900/40 border-yellow-700',
                                            'Selesai' => 'text-green-400 bg-green-900/40 border-green-700',
                                            'Dibatalkan' => 'text-red-400 bg-red-900/40 border-red-700',
                                        ];
                                    @endphp
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full border 
                                        {{ $statusColors[$o->status] ?? 'text-gray-400 bg-gray-800 border-gray-600' }}">
                                        {{ $o->status }}
                                    </span>
                                </td>

                                <!-- AKSI -->
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('riwayat.show', $o->id) }}" 
                                        class="inline-block px-4 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 
                                               text-white text-xs font-medium shadow-md transition-all duration-200">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-gray-500 text-sm">
                                    <div class="flex flex-col items-center justify-center space-y-2">
                                        <span class="text-4xl">📭</span>
                                        <p class="text-gray-400">Belum ada pesanan saat ini</p>
                                        <span class="text-gray-500 text-xs">
                                            Kamu akan melihat data pesanan muncul di sini setelah ada transaksi.
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
