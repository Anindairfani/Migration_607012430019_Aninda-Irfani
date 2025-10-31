<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\Pelanggan;

class Pesanan_controller extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with('pelanggan')->get();
        return view('pesanan.index', compact('pesanans'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::all();
        return view('pesanan.create', compact('pelanggans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_pesanan' => 'required|date',
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'total_harga' => 'required|numeric|min:0',
            'status' => 'required|in:baru,diproses,selesai',
        ]);

        Pesanan::create($request->all());
        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil ditambahkan.');
    }

    public function show($id)
    {
        $pesanan = Pesanan::with(['pelanggan', 'detail_pesanans'])->findOrFail($id);
        return view('pesanan.show', compact('pesanan'));
    }

    public function edit($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $pelanggans = Pelanggan::all();
        return view('pesanan.edit', compact('pesanan', 'pelanggans'));
    }

    public function update(Request $request, $id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update($request->all());
        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Pesanan::findOrFail($id)->delete();
        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil dihapus.');
    }
}
