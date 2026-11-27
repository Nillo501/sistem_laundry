<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksis extends Model
{
    use HasFactory;

    protected $table = 'transaksis';

    protected $fillable = [
        'pelanggan_id',
        'paket_id',
        'tanggal_masuk',
        'tanggal_selesai',
        'berat',
        'harga',
        'total_harga',
        'status_bayar',
        'status_laundry',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'tanggal_selesai' => 'date',
        'berat' => 'integer',
        'harga' => 'integer',
        'total_harga' => 'integer',
    ];

    // Relasi: Transaksi dimiliki oleh satu pelanggan
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggans::class, 'pelanggan_id');
    }

    // Relasi: Transaksi menggunakan satu paket
    public function paket()
    {
        return $this->belongsTo(Pakets::class, 'paket_id');
    }
}
