<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produks';

    protected $fillable = [
        'nama',
        'harga',
        'stok',
        'deskripsi',
    ];

    /**
     * Relasi ke model Detail_pesanan
     * Satu produk bisa muncul di banyak detail pesanan
     */
    public function detail_pesanans()
    {
        return $this->hasMany(Detail_pesanan::class, 'produk_id');
    }
}
