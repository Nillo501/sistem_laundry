<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggans extends Model
{
    use HasFactory;

    protected $table = 'pelanggans';

    protected $fillable = [
        'nama',
        'no_hp',
        'alamat',
    ];

    // Relasi: Pelanggan memiliki banyak transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksis::class, 'pelanggan_id');
    }
}
