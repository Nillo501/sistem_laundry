<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Pelanggan') }}
            </h2>
            <a href="{{ route('pelanggans.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm font-semibold transition">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12 max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white p-6 rounded-lg shadow-sm border">
            <dl class="divide-y divide-gray-200 text-sm">
                <div class="py-3 grid grid-cols-3 gap-4">
                    <dt class="font-semibold text-gray-600">Nama</dt>
                    <dd class="col-span-2 font-semibold text-gray-900">{{ $pelanggan->nama }}</dd>
                </div>
                <div class="py-3 grid grid-cols-3 gap-4">
                    <dt class="font-semibold text-gray-600">No. HP</dt>
                    <dd class="col-span-2">
                        <span class="bg-blue-100 text-blue-800 font-bold px-2.5 py-1 rounded-full text-xs">
                            {{ $pelanggan->no_hp }}
                        </span>
                    </dd>
                </div>
                <div class="py-3 grid grid-cols-3 gap-4">
                    <dt class="font-semibold text-gray-600">Alamat</dt>
                    <dd class="col-span-2 text-gray-700">{{ $pelanggan->alamat }}</dd>
                </div>
            </dl>

            <div class="mt-6 flex items-center justify-center gap-4">
                <a href="{{ route('pelanggans.index') }}" class="bg-gray-500 text-white px-6 py-3 rounded-md font-semibold hover:bg-gray-600 transition">
                    Kembali
                </a>
                <a href="{{ route('pelanggans.edit', $pelanggan) }}" class="bg-blue-600 text-white px-6 py-3 rounded-md font-semibold hover:bg-blue-700 transition">
                    Edit Pelanggan
                </a>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Riwayat Transaksi</h3>
            </div>
            <div class="p-6 overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                        <tr>
                            <th class="p-4 border-b">Tanggal Masuk</th>
                            <th class="p-4 border-b">Paket</th>
                            <th class="p-4 border-b">Berat</th>
                            <th class="p-4 border-b">Total</th>
                            <th class="p-4 border-b">Status Bayar</th>
                            <th class="p-4 border-b">Status Laundry</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y text-sm">
                        @forelse ($pelanggan->transaksis as $trx)
                            <tr class="hover:bg-gray-50">
                                <td class="p-4 text-gray-700">{{ $trx->tanggal_masuk?->format('d/m/Y') }}</td>
                                <td class="p-4 font-semibold text-gray-800">{{ $trx->paket->nama_paket ?? '-' }}</td>
                                <td class="p-4">
                                    <span class="bg-blue-100 text-blue-800 font-bold px-2.5 py-1 rounded-full text-xs">
                                        {{ $trx->berat }} {{ $trx->paket->satuan ?? 'Kg' }}
                                    </span>
                                </td>
                                <td class="p-4 font-bold text-green-600">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                                <td class="p-4"><x-status-badge :value="$trx->status_bayar" /></td>
                                <td class="p-4"><x-status-badge :value="$trx->status_laundry" /></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-gray-500">Belum ada transaksi untuk pelanggan ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
