<!DOCTYPE html>
<html>
<head>
    <title>Data Pesanan</title>
</head>
<body>
    <h1>Daftar Pesanan</h1>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th><th>Tanggal Pesanan</th><th>Pelanggan ID</th><th>Total Harga</th><th>Status</th>
        </tr>
        @foreach($pesanans as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->tanggal_pesanan }}</td>
            <td>{{ $p->pelanggan_id }}</td>
            <td>{{ number_format($p->total_harga, 0, ',', '.') }}</td>
            <td>{{ ucfirst($p->status) }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>