<h2>Daftar Detail Pesanan</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>ID Pesanan</th>
        <th>Produk</th>
        <th>Jumlah</th>
        <th>Harga Satuan</th>
        <th>Subtotal</th>
    </tr>
    @foreach ($detail_pesanans as $d)
    <tr>
        <td>{{ $d->id }}</td>
        <td>{{ $d->pesanan->id }}</td>
        <td>{{ $d->produk->nama }}</td>
        <td>{{ $d->jumlah }}</td>
        <td>{{ $d->harga_satuan }}</td>
        <td>{{ $d->subtotal }}</td>
    </tr>
    @endforeach
</table>
