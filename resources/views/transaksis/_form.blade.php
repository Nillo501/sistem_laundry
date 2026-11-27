@php
    $transaksi = $transaksi ?? null;
    $submitLabel = $submitLabel ?? 'Simpan Data';
@endphp

<div class="mb-4">
    <x-input-label for="pelanggan_id" :value="__('Pelanggan')" />
    <select id="pelanggan_id" name="pelanggan_id" class="w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
        <option value="">-- Pilih Pelanggan --</option>
        @foreach ($pelanggans as $pelanggan)
            <option value="{{ $pelanggan->id }}" @selected(old('pelanggan_id', $transaksi?->pelanggan_id) == $pelanggan->id)>
                {{ $pelanggan->nama }} ({{ $pelanggan->no_hp }})
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('pelanggan_id')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="paket_id" :value="__('Paket Layanan')" />
    <select id="paket_id" name="paket_id" class="w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
        <option value="">-- Pilih Paket --</option>
        @foreach ($pakets as $paket)
            <option value="{{ $paket->id }}" @selected(old('paket_id', $transaksi?->paket_id) == $paket->id)>
                {{ $paket->nama_paket }} - Rp {{ number_format($paket->harga, 0, ',', '.') }} / {{ $paket->satuan }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('paket_id')" class="mt-2" />
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
    <div>
        <x-input-label for="tanggal_masuk" :value="__('Tanggal Masuk')" />
        <x-text-input id="tanggal_masuk" name="tanggal_masuk" type="date" class="w-full" :value="old('tanggal_masuk', $transaksi?->tanggal_masuk?->format('Y-m-d') ?? date('Y-m-d'))" required />
        <x-input-error :messages="$errors->get('tanggal_masuk')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="tanggal_selesai" :value="__('Tanggal Selesai (Opsional)')" />
        <x-text-input id="tanggal_selesai" name="tanggal_selesai" type="date" class="w-full" :value="old('tanggal_selesai', $transaksi?->tanggal_selesai?->format('Y-m-d'))" />
        <x-input-error :messages="$errors->get('tanggal_selesai')" class="mt-2" />
    </div>
</div>

<div class="mb-4">
    <x-input-label for="berat" :value="__('Berat / Jumlah')" />
    <x-text-input id="berat" name="berat" type="number" min="1" class="w-full" :value="old('berat', $transaksi?->berat ?? 1)" required />
    <x-input-error :messages="$errors->get('berat')" class="mt-2" />
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
    <div>
        <x-input-label for="status_bayar" :value="__('Status Pembayaran')" />
        <select id="status_bayar" name="status_bayar" class="w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
            <option value="belum lunas" @selected(old('status_bayar', $transaksi?->status_bayar ?? 'belum lunas') === 'belum lunas')>Belum Lunas</option>
            <option value="lunas" @selected(old('status_bayar', $transaksi?->status_bayar) === 'lunas')>Lunas</option>
        </select>
        <x-input-error :messages="$errors->get('status_bayar')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="status_laundry" :value="__('Status Laundry')" />
        <select id="status_laundry" name="status_laundry" class="w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
            <option value="proses" @selected(old('status_laundry', $transaksi?->status_laundry ?? 'proses') === 'proses')>Proses</option>
            <option value="selesai" @selected(old('status_laundry', $transaksi?->status_laundry) === 'selesai')>Selesai</option>
            <option value="diambil" @selected(old('status_laundry', $transaksi?->status_laundry) === 'diambil')>Diambil</option>
        </select>
        <x-input-error :messages="$errors->get('status_laundry')" class="mt-2" />
    </div>
</div>

<div class="mt-6 flex items-center justify-center gap-4">
    <a href="{{ route('transaksis.index') }}" class="bg-gray-500 text-white px-6 py-3 rounded-md font-semibold hover:bg-gray-600 transition">
        Batal
    </a>
    <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-md font-semibold hover:bg-blue-700 transition">
        {{ $submitLabel }}
    </button>
</div>
