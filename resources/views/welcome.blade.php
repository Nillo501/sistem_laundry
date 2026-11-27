<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Sistem Laundry') }} — Layanan Laundry</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 p-6 font-sans min-h-screen text-gray-800 antialiased">
    <div class="max-w-5xl mx-auto">

        <!-- Top Auth Bar -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-8 bg-white px-5 py-3.5 rounded-xl shadow-sm border">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                <x-application-logo class="h-8 w-8" />
                <span class="font-bold text-gray-800 text-lg">Sistem Laundry</span>
            </a>

            @if (Route::has('login'))
                <div class="flex items-center gap-2.5">
                    @auth
                        <a href="{{ route('dashboard') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-semibold shadow-sm transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-semibold shadow-sm transition">
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="bg-black hover:bg-gray-800 text-white px-4 py-2 rounded-md text-sm font-semibold shadow-sm transition">
                                Register
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>

        <!-- Judul Halaman -->
        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Layanan Laundry</h1>
            <p class="text-gray-500 text-sm mt-1">
                Pilih paket layanan laundry dan hitung estimasi biaya cucian Anda
            </p>
        </div>

        @php
            $categories = $pakets->pluck('satuan')->filter()->unique()->values();
        @endphp

        <!-- Filter Kategori / Satuan -->
        <div class="flex flex-wrap justify-center gap-3 mb-8">
            <button
                type="button"
                onclick="filterCategory('all', this)"
                class="btn-category px-5 py-2 rounded-full font-semibold text-sm transition bg-blue-600 text-white shadow-md"
            >
                Semua Layanan
            </button>
            @foreach ($categories as $category)
                <button
                    type="button"
                    onclick="filterCategory('{{ strtolower($category) }}', this)"
                    class="btn-category px-5 py-2 rounded-full font-semibold text-sm transition bg-white text-gray-600 hover:bg-gray-200 border"
                >
                    Satuan {{ $category }}
                </button>
            @endforeach
        </div>

        <!-- 1. Informasi Pemesan (Simulasi Estimasi) -->
        <div class="bg-white p-6 rounded-xl shadow-sm border mb-6">
            <h2 class="text-lg font-bold text-gray-700 mb-4 pb-2 border-b">
                1. Informasi Pelanggan
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="customer_name" class="block text-sm font-semibold text-gray-600 mb-1">
                        Nama Lengkap
                    </label>
                    <input
                        type="text"
                        id="customer_name"
                        placeholder="Masukkan nama Anda"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                    >
                </div>
                <div>
                    <label for="customer_note" class="block text-sm font-semibold text-gray-600 mb-1">
                        Catatan Cucian (Opsional)
                    </label>
                    <input
                        type="text"
                        id="customer_note"
                        placeholder="Contoh: Pisahkan pakaian putih"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                    >
                </div>
            </div>
        </div>

        <!-- 2. Pilih Paket Layanan -->
        <h2 class="text-lg font-bold text-gray-700 mb-4">
            2. Pilih Paket Layanan
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse ($pakets as $paket)
                <div
                    class="paket-card bg-white rounded-xl shadow-sm border overflow-hidden flex flex-col justify-between"
                    data-category="{{ strtolower($paket->satuan) }}"
                >
                    <div>
                        <div class="bg-gray-200 h-40 flex flex-col items-center justify-center text-gray-500 px-4 text-center">
                            <svg class="w-12 h-12 text-blue-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2zm7 6a4 4 0 100 8 4 4 0 000-8zm-5-3h2m3 0h2" />
                            </svg>
                            <span class="text-xs font-semibold text-gray-600">Estimasi: {{ $paket->estimasi }}</span>
                        </div>

                        <div class="p-4">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-xs bg-blue-100 text-blue-700 font-semibold px-2.5 py-0.5 rounded">
                                    {{ $paket->satuan }}
                                </span>
                                <span class="font-bold text-green-600">
                                    Rp {{ number_format($paket->harga, 0, ',', '.') }}
                                </span>
                            </div>

                            <h3 class="font-bold text-gray-800 text-lg">
                                {{ $paket->nama_paket }}
                            </h3>

                            <p class="text-xs text-gray-500 mt-1 line-clamp-2">
                                {{ $paket->deskripsi ?: 'Layanan cuci bersih, wangi, dan rapi siap pakai.' }}
                            </p>
                        </div>
                    </div>

                    <div class="p-4 bg-gray-50 border-t">
                        <label class="block text-xs font-semibold text-gray-500 mb-1">
                            Jumlah ({{ $paket->satuan }})
                        </label>
                        <input
                            type="number"
                            min="0"
                            value="0"
                            data-name="{{ $paket->nama_paket }}"
                            data-satuan="{{ $paket->satuan }}"
                            data-price="{{ $paket->harga }}"
                            class="item-qty w-full border border-gray-300 rounded-lg px-3 py-1.5 text-center font-bold text-gray-700 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                        >
                    </div>
                </div>
            @empty
                <div class="md:col-span-3 bg-white rounded-xl shadow-sm border p-8 text-center text-gray-500">
                    Belum ada paket layanan tersedia. Silakan login sebagai Admin untuk menambahkan paket layanan.
                </div>
            @endforelse
        </div>

        <!-- Tombol Hitung Estimasi -->
        <div class="mt-8 text-right">
            <button
                type="button"
                onclick="showEstimateModal()"
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3 rounded-xl shadow-md transition"
            >
                Hitung Estimasi Biaya
            </button>
        </div>

        <!-- Modal Konfirmasi Estimasi -->
        <div
            id="confirmModal"
            class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4"
        >
            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl transform transition-all">
                <h3 class="text-xl font-bold text-gray-800 border-b pb-3 mb-4">
                    Ringkasan Estimasi Laundry
                </h3>

                <div class="space-y-2 text-sm text-gray-600 mb-4">
                    <div class="flex justify-between">
                        <span class="font-semibold">Nama:</span>
                        <span id="modalName" class="text-gray-900 font-bold"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-semibold">Catatan:</span>
                        <span id="modalNote" class="text-gray-900 font-medium"></span>
                    </div>
                </div>

                <div class="border-t border-b py-3 mb-4 max-h-48 overflow-y-auto">
                    <p class="font-semibold text-xs text-gray-400 uppercase mb-2">Rincian Layanan</p>
                    <ul id="modalItemList" class="space-y-2 text-sm"></ul>
                </div>

                <div class="flex justify-between items-center text-lg font-bold text-gray-800 mb-6">
                    <span>Estimasi Total:</span>
                    <span id="modalTotalPrice" class="text-green-600 text-xl">Rp 0</span>
                </div>

                <div class="flex gap-3">
                    <button
                        type="button"
                        onclick="closeEstimateModal()"
                        class="w-1/2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2.5 rounded-xl transition"
                    >
                        Tutup
                    </button>
                    @auth
                        <a
                            href="{{ route('transaksis.create') }}"
                            class="w-1/2 bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 rounded-xl shadow transition text-center"
                        >
                            Buat Transaksi
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="w-1/2 bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 rounded-xl shadow transition text-center"
                        >
                            Login Staff
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <script>
        function filterCategory(category, element) {
            document.querySelectorAll('.btn-category').forEach(btn => {
                btn.className = "btn-category px-5 py-2 rounded-full font-semibold text-sm transition bg-white text-gray-600 hover:bg-gray-200 border";
            });
            element.className = "btn-category px-5 py-2 rounded-full font-semibold text-sm transition bg-blue-600 text-white shadow-md";

            document.querySelectorAll('.paket-card').forEach(card => {
                const cardCategory = card.getAttribute('data-category');
                card.style.display = (category === 'all' || cardCategory === category) ? 'flex' : 'none';
            });
        }

        function showEstimateModal() {
            const name = document.getElementById('customer_name').value.trim() || 'Pelanggan';
            const note = document.getElementById('customer_note').value.trim() || '-';
            const items = document.querySelectorAll('.item-qty');

            let itemListHtml = '';
            let grandTotal = 0;
            let hasOrder = false;

            items.forEach(input => {
                const qty = parseInt(input.value, 10) || 0;
                if (qty > 0) {
                    hasOrder = true;
                    const itemName = input.getAttribute('data-name');
                    const satuan = input.getAttribute('data-satuan');
                    const price = parseFloat(input.getAttribute('data-price'));
                    const subtotal = qty * price;
                    grandTotal += subtotal;
                    itemListHtml += `<li class="flex justify-between items-center"><div><span class="font-bold text-gray-800">${itemName}</span><span class="text-xs text-gray-500 block">${qty} ${satuan} @ Rp ${price.toLocaleString('id-ID')}</span></div><span class="font-semibold text-gray-700">Rp ${subtotal.toLocaleString('id-ID')}</span></li>`;
                }
            });

            if (!hasOrder) {
                alert('Pilih minimal 1 paket layanan dengan jumlah lebih dari 0!');
                return;
            }

            document.getElementById('modalName').textContent = name;
            document.getElementById('modalNote').textContent = note;
            document.getElementById('modalItemList').innerHTML = itemListHtml;
            document.getElementById('modalTotalPrice').textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');

            const modal = document.getElementById('confirmModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEstimateModal() {
            const modal = document.getElementById('confirmModal');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }
    </script>
</body>
</html>
