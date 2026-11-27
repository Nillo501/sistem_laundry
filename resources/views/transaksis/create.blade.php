<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tambah Transaksi') }}
            </h2>
            <a href="{{ route('transaksis.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm font-semibold transition">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <form action="{{ route('transaksis.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow-sm border">
            @csrf
            @include('transaksis._form', [
                'pelanggans' => $pelanggans,
                'pakets' => $pakets,
                'submitLabel' => 'Simpan Data',
            ])
        </form>
    </div>
</x-app-layout>
