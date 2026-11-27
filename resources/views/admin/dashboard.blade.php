<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard Admin') }}
            </h2>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('pakets.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-semibold shadow-sm transition">
                    Kelola Paket Layanan
                </a>
                <a href="{{ route('pelanggans.index') }}" class="bg-gray-900 hover:bg-black text-white px-4 py-2 rounded-md text-sm font-semibold shadow-sm transition">
                    Kelola Pelanggan
                </a>
                <a href="{{ route('transaksis.index') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-semibold shadow-sm transition">
                    Kelola Transaksi
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash-message />

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <div class="text-xs font-semibold uppercase tracking-wider text-gray-500">Total Paket Layanan</div>
                    <div class="mt-2 text-2xl font-bold text-gray-800">{{ $totalPakets }}</div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <div class="text-xs font-semibold uppercase tracking-wider text-gray-500">Total Pelanggan</div>
                    <div class="mt-2 text-2xl font-bold text-blue-600">{{ $totalPelanggans }}</div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <div class="text-xs font-semibold uppercase tracking-wider text-gray-500">Total Transaksi</div>
                    <div class="mt-2 text-2xl font-bold text-gray-800">{{ $totalTransaksis }}</div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <div class="text-xs font-semibold uppercase tracking-wider text-gray-500">Pendapatan Lunas</div>
                    <div class="mt-2 text-2xl font-bold text-green-600">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                </div>
            </div>

            @include('partials.recent-transaksis-table')
        </div>
    </div>
</x-app-layout>
