@php
    $pelanggan = $pelanggan ?? null;
    $submitLabel = $submitLabel ?? 'Simpan Data';
@endphp

<div class="mb-4">
    <x-input-label for="nama" :value="__('Nama Pelanggan')" />
    <x-text-input id="nama" name="nama" type="text" class="w-full" :value="old('nama', $pelanggan?->nama)" placeholder="Masukkan nama pelanggan" required />
    <x-input-error :messages="$errors->get('nama')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="no_hp" :value="__('No. HP')" />
    <x-text-input id="no_hp" name="no_hp" type="text" maxlength="15" class="w-full" :value="old('no_hp', $pelanggan?->no_hp)" placeholder="Contoh: 081234567890" required />
    <x-input-error :messages="$errors->get('no_hp')" class="mt-2" />
</div>

<div class="mb-6">
    <x-input-label for="alamat" :value="__('Alamat')" />
    <textarea id="alamat" name="alamat" rows="3" class="w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan alamat lengkap..." required>{{ old('alamat', $pelanggan?->alamat) }}</textarea>
    <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
</div>

<div class="mt-6 flex items-center justify-center gap-4">
    <a href="{{ route('pelanggans.index') }}" class="bg-gray-500 text-white px-6 py-3 rounded-md font-semibold hover:bg-gray-600 transition">
        Batal
    </a>
    <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-md font-semibold hover:bg-blue-700 transition">
        {{ $submitLabel }}
    </button>
</div>
