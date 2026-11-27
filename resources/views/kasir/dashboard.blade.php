<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard Kasir') }}
            </h2>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('transaksis.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-semibold shadow-sm transition">
                    + Buat Transaksi
                </a>
                <a href="{{ route('pelanggans.create') }}" class="bg-gray-900 hover:bg-black text-white px-4 py-2 rounded-md text-sm font-semibold shadow-sm transition">
                    + Tambah Pelanggan
                </a>
                <a href="{{ route('transaksis.index') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-semibold shadow-sm transition">
                    Daftar Transaksi
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash-message />

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <div class="text-xs font-semibold uppercase tracking-wider text-gray-500">Total Pelanggan</div>
                    <div class="mt-2 text-2xl font-bold text-gray-800">{{ $totalPelanggans }}</div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <div class="text-xs font-semibold uppercase tracking-wider text-gray-500">Sedang Diproses</div>
                    <div class="mt-2 text-2xl font-bold text-yellow-600">{{ $transaksiProses }}</div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <div class="text-xs font-semibold uppercase tracking-wider text-gray-500">Selesai</div>
                    <div class="mt-2 text-2xl font-bold text-green-600">{{ $transaksiSelesai }}</div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <div class="text-xs font-semibold uppercase tracking-wider text-gray-500">Belum Lunas</div>
                    <div class="mt-2 text-2xl font-bold text-red-600">{{ $belumLunas }}</div>
                </div>
            </div>

            @include('partials.recent-transaksis-table')
        </div>
    </div>
</x-app-layout>
