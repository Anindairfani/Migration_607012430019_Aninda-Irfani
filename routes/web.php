<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Pelanggan_controller;
use App\Http\Controllers\Produk_controller;
use App\Http\Controllers\Pesanan_controller;
use App\Http\Controllers\Detail_pesanan_controller;

// Saat membuka halaman utama, arahkan ke daftar pelanggan
Route::get('/', function () {
    return redirect()->route('pelanggan.index');
});

// Routing Resource untuk semua entitas
Route::resource('pelanggan', Pelanggan_controller::class);
Route::resource('produk', Produk_controller::class);
Route::resource('pesanan', Pesanan_controller::class);
Route::resource('detail_pesanan', Detail_pesanan_controller::class);
