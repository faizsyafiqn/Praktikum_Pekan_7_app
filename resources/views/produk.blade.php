<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>
</head>
<body>
    <h1>Daftar Produk</h1>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Deskripsi</th>
        </tr>
        @foreach($produks as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->nama }}</td>
            <td>{{ number_format($p->harga, 0, ',', '.') }}</td>
            <td>{{ $p->stok }}</td>
            <td>{{ $p->deskripsi }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>