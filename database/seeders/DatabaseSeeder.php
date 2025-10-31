<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Pesanan;
use App\Models\Detail_pesanan;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Tambahkan pelanggan
        $p1 = Pelanggan::create([
            'nama' => 'Saskia Naila',
            'alamat' => 'Jl. Kenari No. 12, Bandung',
            'email' => 'saskia@example.com',
            'no_telepon' => '081234567890',
        ]);

        $p2 = Pelanggan::create([
            'nama' => 'Andi Saputra',
            'alamat' => 'Jl. Merpati No. 45, Jakarta',
            'email' => 'andi@example.com',
            'no_telepon' => '082112223334',
        ]);

        // Tambahkan produk
        $pr1 = Produk::create([
            'nama' => 'Buku Tulis',
            'harga' => 15000,
            'stok' => 100,
            'deskripsi' => 'Buku 100 lembar',
        ]);

        $pr2 = Produk::create([
            'nama' => 'Pulpen Hitam',
            'harga' => 3000,
            'stok' => 200,
            'deskripsi' => 'Pulpen tinta hitam',
        ]);

        // Tambahkan pesanan
        $ps1 = Pesanan::create([
            'tanggal_pesanan' => now(),
            'pelanggan_id' => $p1->id,
            'total_harga' => 36000,
            'status' => 'selesai',
        ]);

        // Tambahkan detail pesanan
        Detail_pesanan::create([
            'pesanan_id' => $ps1->id,
            'produk_id' => $pr1->id,
            'jumlah' => 2,
            'harga_satuan' => 15000,
            'subtotal' => 30000,
        ]);

        Detail_pesanan::create([
            'pesanan_id' => $ps1->id,
            'produk_id' => $pr2->id,
            'jumlah' => 2,
            'harga_satuan' => 3000,
            'subtotal' => 6000,
        ]);
    }
}
