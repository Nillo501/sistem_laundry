<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pakets;

class PaketsSeeder extends Seeder
{
    public function run(): void
    {
        $pakets = [
            [
                'nama_paket' => 'Reguler',
                'harga' => 7000,
                'satuan' => 'Kg',
                'estimasi' => '3-4 hari',
                'deskripsi' => 'Layanan laundry reguler.'
            ],
            [
                'nama_paket' => 'Ekspres',
                'harga' => 12000,
                'satuan' => 'Kg',
                'estimasi' => '1-2 hari',
                'deskripsi' => 'Layanan laundry ekspres.'
            ],
            [
                'nama_paket' => 'Superkilat',
                'harga' => 25000,
                'satuan' => 'Kg',
                'estimasi' => '5 jam',
                'deskripsi' => 'Layanan laundry superkilat.'
            ],w
        ];

        foreach ($pakets as $paket) {
            Pakets::updateOrCreate(
                ['nama_paket' => $paket['nama_paket']],
                $paket
            );
        }
    }
}
