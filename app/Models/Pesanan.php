<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanans';

    protected $fillable = [
        'tanggal_pesanan',
        'pelanggan_id',
        'total_harga',
        'status',
    ];

    /**
     * Relasi ke model Pelanggan
     * Setiap pesanan dimiliki oleh satu pelanggan
     */
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    /**
     * Relasi ke model Detail_pesanan
     * Satu pesanan bisa punya banyak detail pesanan
     */
    public function detail_pesanans()
    {
        return $this->hasMany(Detail_pesanan::class, 'pesanan_id');
    }
}
