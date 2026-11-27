<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar Pelanggan') }}
            </h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('pelanggans.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-semibold shadow-sm transition">
                    + Tambah Pelanggan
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
                            <th class="p-4 border-b">Nama</th>
                            <th class="p-4 border-b">No. HP</th>
                            <th class="p-4 border-b">Alamat</th>
                            <th class="p-4 border-b text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y text-sm">
                        @forelse ($pelanggans as $pelanggan)
                            <tr class="hover:bg-gray-50">
                                <td class="p-4 font-semibold text-gray-800">{{ $pelanggan->nama }}</td>
                                <td class="p-4">
                                    <span class="bg-blue-100 text-blue-800 font-bold px-2.5 py-1 rounded-full text-xs">
                                        {{ $pelanggan->no_hp }}
                                    </span>
                                </td>
                                <td class="p-4 text-gray-600">{{ $pelanggan->alamat }}</td>
                                <td class="p-4 text-center whitespace-nowrap">
                                    <a href="{{ route('pelanggans.show', $pelanggan) }}" class="text-gray-700 hover:underline mr-3 font-semibold">Detail</a>
                                    <a href="{{ route('pelanggans.edit', $pelanggan) }}" class="text-blue-600 hover:underline mr-3 font-semibold">Edit</a>
                                    <form action="{{ route('pelanggans.destroy', $pelanggan) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pelanggan ini? Semua transaksi terkait juga akan terhapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline font-semibold">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-6 text-center text-gray-500">Belum ada data pelanggan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
