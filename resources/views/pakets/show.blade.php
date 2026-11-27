<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Paket Layanan') }}
            </h2>
            <a href="{{ route('pakets.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm font-semibold transition">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow-sm border">
            <dl class="divide-y divide-gray-200 text-sm">
                <div class="py-3 grid grid-cols-3 gap-4">
                    <dt class="font-semibold text-gray-600">Nama Paket</dt>
                    <dd class="col-span-2 font-semibold text-gray-900">{{ $paket->nama_paket }}</dd>
                </div>
                <div class="py-3 grid grid-cols-3 gap-4">
                    <dt class="font-semibold text-gray-600">Harga</dt>
                    <dd class="col-span-2 font-bold text-green-600">Rp {{ number_format($paket->harga, 0, ',', '.') }} / {{ $paket->satuan }}</dd>
                </div>
                <div class="py-3 grid grid-cols-3 gap-4">
                    <dt class="font-semibold text-gray-600">Estimasi</dt>
                    <dd class="col-span-2">
                        <span class="bg-blue-100 text-blue-800 font-bold px-2.5 py-1 rounded-full text-xs">
                            {{ $paket->estimasi }}
                        </span>
                    </dd>
                </div>
                <div class="py-3 grid grid-cols-3 gap-4">
                    <dt class="font-semibold text-gray-600">Deskripsi</dt>
                    <dd class="col-span-2 text-gray-700">{{ $paket->deskripsi ?? '-' }}</dd>
                </div>
            </dl>

            <div class="mt-6 flex items-center justify-center gap-4">
                <a href="{{ route('pakets.index') }}" class="bg-gray-500 text-white px-6 py-3 rounded-md font-semibold hover:bg-gray-600 transition">
                    Kembali
                </a>
                <a href="{{ route('pakets.edit', $paket) }}" class="bg-blue-600 text-white px-6 py-3 rounded-md font-semibold hover:bg-blue-700 transition">
                    Edit Layanan
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
