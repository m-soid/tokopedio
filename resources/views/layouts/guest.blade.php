<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Tokopedio') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="font-sans antialiased text-gray-100 bg-gradient-to-br from-gray-950 via-gray-900 to-gray-800 min-h-screen flex flex-col justify-center items-center">
        <!-- LOGO -->
        <div class="mb-8 text-center">
            <a href="/" class="flex flex-col items-center space-y-3">
                <h1 class="text-2xl font-bold tracking-wide text-green-400">Tokopedio</h1>
            </a>
        </div>

        <!-- CARD -->
        <div class="w-full sm:max-w-md px-8 py-8 bg-gray-900 border border-gray-800 rounded-2xl shadow-[0_0_25px_-5px_rgba(0,0,0,0.5)]">
            {{ $slot }}
        </div>

        <!-- FOOTER -->
        <footer class="mt-8 text-sm text-gray-500 text-center">
            © {{ date('Y') }} Tokopedio — Dibuat dengan ❤️ oleh Rais Bima
        </footer>
    </body>
</html>
