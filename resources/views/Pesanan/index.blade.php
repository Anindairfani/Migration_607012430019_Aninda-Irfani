<h2>Daftar Pesanan</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Tanggal Pesanan</th>
        <th>Pelanggan</th>
        <th>Total Harga</th>
        <th>Status</th>
    </tr>
    @foreach ($pesanans as $ps)
    <tr>
        <td>{{ $ps->id }}</td>
        <td>{{ $ps->tanggal_pesanan }}</td>
        <td>{{ $ps->pelanggan->nama }}</td>
        <td>{{ $ps->total_harga }}</td>
        <td>{{ $ps->status }}</td>
    </tr>
    @endforeach
</table>
