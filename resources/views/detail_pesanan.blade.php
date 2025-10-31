<!DOCTYPE html>
<html>
<head>
    <title>Detail Pesanan</title>
</head>
<body>
    <h1>Daftar Detail Pesanan</h1>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th><th>ID Pesanan</th><th>ID Produk</th><th>Jumlah</th><th>Harga Satuan</th><th>Subtotal</th>
        </tr>
        @foreach($detail_pesanans as $d)
        <tr>
            <td>{{ $d->id }}</td>
            <td>{{ $d->pesanan_id }}</td>
            <td>{{ $d->produk_id }}</td>
            <td>{{ $d->jumlah }}</td>
            <td>{{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
            <td>{{ number_format($d->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
