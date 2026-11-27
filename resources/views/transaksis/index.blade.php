<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar Transaksi') }}
            </h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('transaksis.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-semibold shadow-sm transition">
                    + Tambah Transaksi
                </a>
                <a href="{{ route('dashboard') }}" class="bg-gray-900 hover:bg-black text-white px-4 py-2 rounded-md text-sm font-semibold shadow-sm transition">
                    Dashboard
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <x-flash-message />

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
            <div class="p-6 text-gray-900 overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                        <tr>
                            <th class="p-4 border-b"># ID</th>
                            <th class="p-4 border-b">Pelanggan</th>
                            <th class="p-4 border-b">Paket</th>
                            <th class="p-4 border-b">Tanggal</th>
                            <th class="p-4 border-b">Berat</th>
                            <th class="p-4 border-b">Total Harga</th>
                            <th class="p-4 border-b">Bayar</th>
                            <th class="p-4 border-b">Laundry</th>
                            <th class="p-4 border-b text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y text-sm">
                        @forelse ($transaksis as $transaksi)
                            <tr class="hover:bg-gray-50">
                                <td class="p-4 font-bold text-gray-700">#{{ $transaksi->id }}</td>
                                <td class="p-4 font-semibold text-gray-800">{{ $transaksi->pelanggan->nama ?? '-' }}</td>
                                <td class="p-4 text-gray-700">{{ $transaksi->paket->nama_paket ?? '-' }}</td>
                                <td class="p-4 text-xs text-gray-600 whitespace-nowrap">
                                    <div>Masuk: {{ $transaksi->tanggal_masuk?->format('d/m/Y') }}</div>
                                    <div>Selesai: {{ $transaksi->tanggal_selesai?->format('d/m/Y') ?? '-' }}</div>
                                </td>
                                <td class="p-4">
                                    <span class="bg-blue-100 text-blue-800 font-bold px-2.5 py-1 rounded-full text-xs">
                                        {{ $transaksi->berat }} {{ $transaksi->paket->satuan ?? 'Kg' }}
                                    </span>
                                </td>
                                <td class="p-4 font-bold text-green-600 whitespace-nowrap">
                                    Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                                </td>
                                <td class="p-4">
                                    <x-status-badge :value="$transaksi->status_bayar" />
                                </td>
                                <td class="p-4">
                                    <x-status-badge :value="$transaksi->status_laundry" />
                                </td>
                                <td class="p-4 text-center whitespace-nowrap">
                                    <a href="{{ route('transaksis.show', $transaksi) }}" class="text-gray-700 hover:underline mr-3 font-semibold">Detail</a>
                                    <a href="{{ route('transaksis.edit', $transaksi) }}" class="text-blue-600 hover:underline mr-3 font-semibold">Edit</a>
                                    <form action="{{ route('transaksis.destroy', $transaksi) }}" method="POST" class="inline" onsubmit="return confirm('Hapus transaksi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline font-semibold">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="p-6 text-center text-gray-500">Belum ada data transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
