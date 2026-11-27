<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <h3 class="text-lg font-semibold text-gray-800">Transaksi Terbaru</h3>
        <a href="{{ route('transaksis.index') }}" class="text-sm text-blue-600 hover:underline font-semibold">
            Lihat Semua →
        </a>
    </div>

    <div class="p-6 text-gray-900 overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                <tr>
                    <th class="p-4 border-b"># ID</th>
                    <th class="p-4 border-b">Pelanggan</th>
                    <th class="p-4 border-b">Paket &amp; Berat</th>
                    <th class="p-4 border-b">Total Harga</th>
                    <th class="p-4 border-b">Status Bayar</th>
                    <th class="p-4 border-b">Status Laundry</th>
                    <th class="p-4 border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y text-sm">
                @forelse ($transaksiTerbaru as $trx)
                    <tr class="hover:bg-gray-50">
                        <td class="p-4 font-bold text-gray-700">#{{ $trx->id }}</td>
                        <td class="p-4 font-medium text-gray-800">{{ $trx->pelanggan->nama ?? '-' }}</td>
                        <td class="p-4">
                            <div class="font-semibold text-gray-800">{{ $trx->paket->nama_paket ?? '-' }}</div>
                            <span class="inline-block mt-1 bg-blue-100 text-blue-800 font-bold px-2.5 py-0.5 rounded-full text-xs">
                                {{ $trx->berat }} {{ $trx->paket->satuan ?? 'Kg' }}
                            </span>
                        </td>
                        <td class="p-4 font-bold text-green-600">
                            Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
                        </td>
                        <td class="p-4">
                            <x-status-badge :value="$trx->status_bayar" />
                        </td>
                        <td class="p-4">
                            <x-status-badge :value="$trx->status_laundry" />
                        </td>
                        <td class="p-4 text-center whitespace-nowrap">
                            <a href="{{ route('transaksis.show', $trx) }}" class="text-gray-700 hover:underline mr-3 font-semibold">Detail</a>
                            <a href="{{ route('transaksis.edit', $trx) }}" class="text-blue-600 hover:underline font-semibold">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-6 text-center text-gray-500">Belum ada transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
