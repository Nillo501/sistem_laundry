<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pakets extends Model
{
    use HasFactory;

    protected $table = 'pakets';

    protected $fillable = [
        'nama_paket',
        'harga',
        'estimasi',
        'satuan',
        'deskripsi',
    ];

    // Relasi: Paket memiliki banyak transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksis::class, 'paket_id');
    }
}
