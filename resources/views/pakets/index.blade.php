<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Master Paket Layanan') }}
            </h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('pakets.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-semibold shadow-sm transition">
                    + Tambah Layanan
                </a>
                <a href="{{ route('admin.dashboard') }}" class="bg-gray-900 hover:bg-black text-white px-4 py-2 rounded-md text-sm font-semibold shadow-sm transition">
                    Dashboard Admin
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
                            <th class="p-4 border-b">Nama Paket</th>
                            <th class="p-4 border-b">Harga</th>
                            <th class="p-4 border-b">Satuan</th>
                            <th class="p-4 border-b">Estimasi</th>
                            <th class="p-4 border-b">Deskripsi</th>
                            <th class="p-4 border-b text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y text-sm">
                        @forelse ($pakets as $paket)
                            <tr class="hover:bg-gray-50">
                                <td class="p-4 font-semibold text-gray-800">{{ $paket->nama_paket }}</td>
                                <td class="p-4 font-bold text-green-600">Rp {{ number_format($paket->harga, 0, ',', '.') }}</td>
                                <td class="p-4">
                                    <span class="bg-blue-100 text-blue-800 font-bold px-2.5 py-1 rounded-full text-xs">
                                        {{ $paket->satuan }}
                                    </span>
                                </td>
                                <td class="p-4 text-gray-700">{{ $paket->estimasi }}</td>
                                <td class="p-4 text-gray-500">{{ $paket->deskripsi ?? '-' }}</td>
                                <td class="p-4 text-center whitespace-nowrap">
                                    <a href="{{ route('pakets.show', $paket) }}" class="text-gray-700 hover:underline mr-3 font-semibold">Detail</a>
                                    <a href="{{ route('pakets.edit', $paket) }}" class="text-blue-600 hover:underline mr-3 font-semibold">Edit</a>
                                    <form action="{{ route('pakets.destroy', $paket) }}" method="POST" class="inline" onsubmit="return confirm('Hapus layanan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline font-semibold">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-gray-500">Belum ada data layanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
