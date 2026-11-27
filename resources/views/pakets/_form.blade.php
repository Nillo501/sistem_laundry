@php
    $paket = $paket ?? null;
    $submitLabel = $submitLabel ?? 'Simpan Data';
@endphp

<div class="mb-4">
    <x-input-label for="nama_paket" :value="__('Nama Paket')" />
    <x-text-input id="nama_paket" name="nama_paket" type="text" class="w-full" :value="old('nama_paket', $paket?->nama_paket)" placeholder="Contoh: Cuci Kering" required />
    <x-input-error :messages="$errors->get('nama_paket')" class="mt-2" />
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
    <div>
        <x-input-label for="harga" :value="__('Harga (Rp)')" />
        <x-text-input id="harga" name="harga" type="number" min="0" class="w-full" :value="old('harga', $paket?->harga)" placeholder="Contoh: 8000" required />
        <x-input-error :messages="$errors->get('harga')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="satuan" :value="__('Satuan')" />
        <x-text-input id="satuan" name="satuan" type="text" class="w-full" :value="old('satuan', $paket?->satuan ?? 'Kg')" required />
        <x-input-error :messages="$errors->get('satuan')" class="mt-2" />
    </div>
</div>

<div class="mb-4">
    <x-input-label for="estimasi" :value="__('Estimasi Waktu')" />
    <x-text-input id="estimasi" name="estimasi" type="text" class="w-full" :value="old('estimasi', $paket?->estimasi)" placeholder="Contoh: 2-3 hari" required />
    <x-input-error :messages="$errors->get('estimasi')" class="mt-2" />
</div>

<div class="mb-6">
    <x-input-label for="deskripsi" :value="__('Deskripsi (Opsional)')" />
    <textarea id="deskripsi" name="deskripsi" rows="3" class="w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan deskripsi layanan...">{{ old('deskripsi', $paket?->deskripsi) }}</textarea>
    <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
</div>

<div class="mt-6 flex items-center justify-center gap-4">
    <a href="{{ route('pakets.index') }}" class="bg-gray-500 text-white px-6 py-3 rounded-md font-semibold hover:bg-gray-600 transition">
        Batal
    </a>
    <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-md font-semibold hover:bg-blue-700 transition">
        {{ $submitLabel }}
    </button>
</div>
