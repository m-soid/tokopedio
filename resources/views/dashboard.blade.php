<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-100 leading-tight tracking-wide">
            🛒 Tokopedio - Dashboard Produk
        </h2>
    </x-slot>

    <div class="p-10 bg-gray-900 min-h-screen text-white">
        <!-- Greeting Section -->
        <div class="bg-gradient-to-r from-green-700/20 to-blue-700/20 border border-gray-700 shadow-lg rounded-2xl p-8 mb-10 backdrop-blur-sm">
            <h1 class="text-2xl font-bold">
                Selamat Datang, <span class="text-green-400">{{ Auth::user()->name }}</span> 👋
            </h1>
            <p class="text-gray-300 mt-2 text-sm">
                Temukan produk terbaik hari ini dan nikmati pengalaman belanja yang menyenangkan ✨
            </p>
        </div>

        <!-- Product List Section -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @foreach ($produk as $p)
                <div 
                    class="group bg-gray-800 border border-gray-700 rounded-2xl p-5 shadow-md 
                           transition-all duration-300 ease-in-out hover:shadow-lg hover:shadow-green-500/20 hover:border-green-400/40"
                >
                    <!-- Product Image -->
                    <div class="relative overflow-hidden rounded-xl mb-4">
                        <img 
                            src="{{ asset('storage/' . $p->gambar) }}" 
                            alt="{{ $p->nama }}" 
                            class="w-full h-56 object-cover rounded-xl transform transition-transform duration-500 group-hover:scale-105"
                        >
                        <!-- Small Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 rounded-xl"></div>
                    </div>

                    <!-- Product Info -->
                    <div class="space-y-2">
                        <h3 class="font-bold text-lg text-white truncate">{{ $p->nama }}</h3>
                        <p class="text-gray-400 text-sm line-clamp-2">{{ $p->deskripsi }}</p>
                    </div>

                    <!-- Price & Stock -->
                    <div class="flex justify-between items-center mt-4 border-t border-gray-700 pt-3">
                        <span class="text-green-400 font-semibold text-lg">
                            Rp {{ number_format($p->harga, 0, ',', '.') }}
                        </span>
                        <span class="text-sm text-gray-400 bg-gray-700/50 px-3 py-1 rounded-full">
                            Stok: {{ $p->stok }}
                        </span>
                    </div>

                    <!-- Buy Button -->
                    <a 
                        href="{{ route('dashboard.show', $p->id) }}" 
                        class="block mt-5 w-full bg-gradient-to-r from-green-600 to-blue-600 
                               hover:from-green-500 hover:to-blue-500 text-white font-semibold py-2.5 
                               rounded-lg text-center transition-all duration-300 shadow-md hover:shadow-green-400/20"
                    >
                        🛍️ Beli Sekarang
                    </a>
                </div>
            @endforeach
        </div>

        <!-- Jika produk kosong -->
        @if ($produk->isEmpty())
            <div class="text-center text-gray-400 mt-20">
                <p class="text-lg">Belum ada produk yang tersedia 😔</p>
            </div>
        @endif
    </div>
</x-app-layout>
