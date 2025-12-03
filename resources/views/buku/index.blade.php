<!DOCTYPE html>
<html>
<head>
    <title>Daftar Buku</title>
</head>
<body>
    <h2>Daftar Buku</h2>
    <a href="{{ url('/') }}">Kembali ke Home</a>
    <br><br>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Pengarang</th>
            <th>Kategori</th>
        </tr>
        @foreach($buku as $item)
        <tr>
            <td>{{ $item->ID_Buku }}</td>
            <td>{{ $item->Judul }}</td>
            <td>{{ $item->Pengarang }}</td>
            <td>{{ $item->Kategori }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
