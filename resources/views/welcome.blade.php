<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tokopedio — Temukan Produkmu</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-950 text-gray-100 font-sans antialiased">

    <!-- NAVBAR -->
    <nav class="sticky top-0 z-50 border-b border-gray-800 bg-gray-900/80 backdrop-blur">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <!-- Logo -->
            <div class="flex items-center gap-2">
                <span class="text-2xl font-bold text-green-400">🛍️ Tokopedio</span>
            </div>

            <!-- Menu -->
            <div class="flex items-center gap-3">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-lg text-sm font-semibold transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="text-sm text-gray-300 hover:text-blue-400 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="px-4 py-2 bg-green-600 hover:bg-green-700 rounded-lg text-sm font-semibold transition">
                            Daftar
                        </a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="max-w-6xl mx-auto px-6 py-20 text-center">
        <h1 class="text-4xl sm:text-6xl font-bold mb-6 leading-tight">
            Selamat Datang di <span class="text-green-400">Tokopedio</span> 🚀
        </h1>

        <p class="text-gray-400 max-w-2xl mx-auto mb-10 text-lg">
            Platform e-commerce modern untuk menjual dan membeli produk dengan mudah, cepat, dan aman.
        </p>

        <div class="flex justify-center gap-4">
            <a href="{{ route('register') }}"
               class="px-6 py-3 bg-green-600 hover:bg-green-700 rounded-xl text-white font-semibold transition">
                Mulai Jualan
            </a>

            <a href="{{ route('login') }}"
               class="px-6 py-3 border border-gray-700 hover:border-blue-600 rounded-xl text-gray-200 hover:text-blue-400 transition">
                Masuk Sekarang
            </a>
        </div>
    </section>

    <!-- FITUR SECTION -->
    <section id="fitur" class="max-w-6xl mx-auto px-6 py-16">
        <h2 class="text-3xl font-bold text-center mb-12 text-white">
            ✨ Fitur Unggulan
        </h2>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Card 1 -->
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 text-center shadow-lg hover:-translate-y-1 transition-transform duration-200">
                <div class="text-4xl mb-3">⚡</div>
                <h3 class="text-lg font-semibold mb-2 text-blue-400">Cepat & Responsif</h3>
                <p class="text-gray-400 text-sm">
                    Transaksi dan pengelolaan produk yang cepat tanpa hambatan.
                </p>
            </div>

            <!-- Card 2 -->
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 text-center shadow-lg hover:-translate-y-1 transition-transform duration-200">
                <div class="text-4xl mb-3">🛒</div>
                <h3 class="text-lg font-semibold mb-2 text-blue-400">Kelola Produk Mudah</h3>
                <p class="text-gray-400 text-sm">
                    Tambah, ubah, atau hapus produk dengan tampilan yang sederhana.
                </p>
            </div>

            <!-- Card 3 -->
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 text-center shadow-lg hover:-translate-y-1 transition-transform duration-200">
                <div class="text-4xl mb-3">💬</div>
                <h3 class="text-lg font-semibold mb-2 text-blue-400">Notifikasi Real-time</h3>
                <p class="text-gray-400 text-sm">
                    Dapatkan info pesanan dan status terbaru secara instan.
                </p>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="border-t border-gray-800 py-10 text-center text-sm text-gray-500">
        <p>&copy; {{ date('Y') }} Tokopedio. Dibuat dengan 💙 oleh Tim Dev.</p>
    </footer>

</body>
</html>
