<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Sistem Laundry') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-800 antialiased bg-gray-100">
        <div class="min-h-screen flex flex-col sm:justify-center items-center px-4 py-8 bg-gray-100">
            <div class="text-center">
                <a href="{{ url('/') }}" class="inline-flex flex-col items-center gap-2 group">
                    <x-application-logo class="w-16 h-16 transition-transform group-hover:scale-105" />
                    <span class="text-2xl font-bold text-gray-800">Sistem Laundry</span>
                </a>
                <p class="text-xs text-gray-500 mt-1">Kelola layanan, pelanggan, dan transaksi cucian dengan cepat</p>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-white shadow-sm border border-gray-200 overflow-hidden rounded-xl">
                {{ $slot }}
            </div>

            <div class="mt-4 text-center">
                <a href="{{ url('/') }}" class="text-sm text-gray-500 hover:text-blue-600 font-medium transition">
                    ← Kembali ke Halaman Layanan
                </a>
            </div>
        </div>
    </body>
</html>
