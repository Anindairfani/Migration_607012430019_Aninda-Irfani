<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Detail_pesanan;
use App\Models\Pesanan;
use App\Models\Produk;

class Detail_pesanan_controller extends Controller
{
    public function index()
    {
        $detail_pesanans = Detail_pesanan::with(['pesanan', 'produk'])->get();
        return view('detail_pesanan.index', compact('detail_pesanans'));
    }

    public function create()
    {
        $pesanans = Pesanan::all();
        $produks = Produk::all();
        return view('detail_pesanan.create', compact('pesanans', 'produks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pesanan_id' => 'required|exists:pesanans,id',
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            'harga_satuan' => 'required|numeric|min:0',
        ]);

        $subtotal = $request->jumlah * $request->harga_satuan;
        Detail_pesanan::create([
            'pesanan_id' => $request->pesanan_id,
            'produk_id' => $request->produk_id,
            'jumlah' => $request->jumlah,
            'harga_satuan' => $request->harga_satuan,
            'subtotal' => $subtotal,
        ]);

        return redirect()->route('detail_pesanan.index')->with('success', 'Detail pesanan berhasil ditambahkan.');
    }

    public function show($id)
    {
        $detail = Detail_pesanan::with(['pesanan', 'produk'])->findOrFail($id);
        return view('detail_pesanan.show', compact('detail'));
    }

    public function edit($id)
    {
        $detail = Detail_pesanan::findOrFail($id);
        $pesanans = Pesanan::all();
        $produks = Produk::all();
        return view('detail_pesanan.edit', compact('detail', 'pesanans', 'produks'));
    }

    public function update(Request $request, $id)
    {
        $detail = Detail_pesanan::findOrFail($id);
        $subtotal = $request->jumlah * $request->harga_satuan;

        $detail->update([
            'pesanan_id' => $request->pesanan_id,
            'produk_id' => $request->produk_id,
            'jumlah' => $request->jumlah,
            'harga_satuan' => $request->harga_satuan,
            'subtotal' => $subtotal,
        ]);

        return redirect()->route('detail_pesanan.index')->with('success', 'Detail pesanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Detail_pesanan::findOrFail($id)->delete();
        return redirect()->route('detail_pesanan.index')->with('success', 'Detail pesanan berhasil dihapus.');
    }
}
