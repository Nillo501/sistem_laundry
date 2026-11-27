<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Transaksi') }} #{{ $transaksi->id }}
            </h2>
            <a href="{{ route('transaksis.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm font-semibold transition">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow-sm border">
            <dl class="divide-y divide-gray-200 text-sm">
                <div class="py-3 grid grid-cols-3 gap-4">
                    <dt class="font-semibold text-gray-600">Pelanggan</dt>
                    <dd class="col-span-2 font-semibold text-gray-900">{{ $transaksi->pelanggan->nama ?? '-' }} ({{ $transaksi->pelanggan->no_hp ?? '-' }})</dd>
                </div>
                <div class="py-3 grid grid-cols-3 gap-4">
                    <dt class="font-semibold text-gray-600">Paket Layanan</dt>
                    <dd class="col-span-2 font-medium text-gray-900">{{ $transaksi->paket->nama_paket ?? '-' }}</dd>
                </div>
                <div class="py-3 grid grid-cols-3 gap-4">
                    <dt class="font-semibold text-gray-600">Tanggal Masuk</dt>
                    <dd class="col-span-2 text-gray-700">{{ $transaksi->tanggal_masuk?->format('d/m/Y') }}</dd>
                </div>
                <div class="py-3 grid grid-cols-3 gap-4">
                    <dt class="font-semibold text-gray-600">Tanggal Selesai</dt>
                    <dd class="col-span-2 text-gray-700">{{ $transaksi->tanggal_selesai?->format('d/m/Y') ?? '-' }}</dd>
                </div>
                <div class="py-3 grid grid-cols-3 gap-4">
                    <dt class="font-semibold text-gray-600">Berat / Jumlah</dt>
                    <dd class="col-span-2">
                        <span class="bg-blue-100 text-blue-800 font-bold px-2.5 py-1 rounded-full text-xs">
                            {{ $transaksi->berat }} {{ $transaksi->paket->satuan ?? 'Kg' }}
                        </span>
                    </dd>
                </div>
                <div class="py-3 grid grid-cols-3 gap-4">
                    <dt class="font-semibold text-gray-600">Harga Satuan</dt>
                    <dd class="col-span-2 text-gray-800 font-medium">Rp {{ number_format($transaksi->harga, 0, ',', '.') }}</dd>
                </div>
                <div class="py-3 grid grid-cols-3 gap-4">
                    <dt class="font-semibold text-gray-600">Total Harga</dt>
                    <dd class="col-span-2 font-bold text-green-600 text-base">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</dd>
                </div>
                <div class="py-3 grid grid-cols-3 gap-4">
                    <dt class="font-semibold text-gray-600">Status Pembayaran</dt>
                    <dd class="col-span-2"><x-status-badge :value="$transaksi->status_bayar" /></dd>
                </div>
                <div class="py-3 grid grid-cols-3 gap-4">
                    <dt class="font-semibold text-gray-600">Status Laundry</dt>
                    <dd class="col-span-2"><x-status-badge :value="$transaksi->status_laundry" /></dd>
                </div>
            </dl>

            <div class="mt-6 flex items-center justify-center gap-4">
                <a href="{{ route('transaksis.index') }}" class="bg-gray-500 text-white px-6 py-3 rounded-md font-semibold hover:bg-gray-600 transition">
                    Kembali
                </a>
                <a href="{{ route('transaksis.edit', $transaksi) }}" class="bg-blue-600 text-white px-6 py-3 rounded-md font-semibold hover:bg-blue-700 transition">
                    Edit Transaksi
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
