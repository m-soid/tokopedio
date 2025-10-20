<x-app-layout>
    <div class="p-8 text-white space-y-6">

        <!-- Greeting -->
        <div class="bg-gradient-to-r from-gray-900 to-gray-800 border border-gray-700 shadow-lg rounded-xl p-6">
            <h1 class="text-xl font-semibold">Halo, {{ Auth::user()->name }} 👋</h1>
            <p class="text-sm text-gray-400 mt-1">
                Selamat datang kembali! Semoga harimu menyenangkan dan penuh semangat 🚀
            </p>
        </div>

        <!-- Header Kelola Produk -->
        <div class="flex justify-between items-center bg-gray-900 border border-gray-700 shadow-md rounded-xl p-6">
            <div>
                <h1 class="text-lg font-bold text-white">Kelola Produk</h1>
                <p class="text-xs text-gray-400 mt-1">
                    Tambahkan produk baru dan kelola produk yang sudah ada dengan mudah
                </p>
            </div>
            <a href="{{ url('seller/produk/create') }}" 
               class="flex items-center gap-2 px-4 py-2 rounded-lg bg-green-600 hover:bg-green-700 text-white text-sm font-medium transition">
                <span class="text-lg">＋</span> Tambah Produk
            </a>
        </div>

        <!-- Tabel Produk -->
        <div class="bg-gray-900 border border-gray-700 rounded-xl overflow-hidden shadow-lg">
            <table class="w-full text-sm text-left text-gray-400">
                <thead class="text-xs uppercase bg-gray-800/90 text-gray-300">
                    <tr>
                        <th class="px-5 py-3">No</th>
                        <th class="px-5 py-3">Nama</th>
                        <th class="px-5 py-3">Harga</th>
                        <th class="px-5 py-3">Stok</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Gambar</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($produk as $p)
                        <tr class="border-t border-gray-800 hover:bg-gray-800/50 transition-all duration-200">
                            <td class="px-5 py-3">{{ $loop->iteration }}</td>
                            <td class="px-5 py-3 font-medium text-white">{{ $p['nama'] }}</td>
                            <td class="px-5 py-3 text-green-400 font-semibold">
                                Rp{{ number_format($p['harga'], 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3">{{ $p['stok'] }}</td>

                            <!-- Status -->
                            <td class="px-5 py-3">
                                @if ($p['status'] === 'aktif')
                                    <span class="px-3 py-1 text-xs font-semibold text-green-400 bg-green-900/30 border border-green-600 rounded-lg">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs font-semibold text-red-400 bg-red-900/30 border border-red-600 rounded-lg">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <!-- Gambar -->
                            <td class="px-5 py-3">
                                <img src="{{ asset('storage/' . $p['gambar']) }}" 
                                     alt="{{ $p['nama'] }}" 
                                     class="w-16 h-16 object-cover rounded-lg border border-gray-700 hover:scale-105 transition">
                            </td>

                            <!-- Aksi -->
                            <td class="px-5 py-3 text-right space-x-2">
                                <a href="{{ route('produk.edit', $p->id) }}" 
                                   class="inline-block px-3 py-1 text-xs font-medium rounded-md bg-blue-600 text-white hover:bg-blue-700 transition">
                                    Edit
                                </a>
                                <form action="{{ route('produk.destroy', $p->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            onclick="return confirm('Yakin ingin menghapus produk ini?')"
                                            class="px-3 py-1 text-xs font-medium rounded-md bg-red-600 text-white hover:bg-red-700 transition">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-6 text-gray-500">
                                Belum ada produk yang ditambahkan 🛒
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>
