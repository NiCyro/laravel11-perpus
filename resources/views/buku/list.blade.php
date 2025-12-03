<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Buku</h2>
        <a href="{{ route('buku.create') }}" class="btn btn-primary">Tambah Buku</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($buku as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->Judul }}</td>
                    <td>{{ $row->Pengarang }}</td>
                    <td>{{ $optkategori[$row->Kategori] ?? $row->Kategori }}</td>
                    <td>
                        @auth
                        <!-- Tombol Edit -->
                        <a href="{{ route('buku.edit', $row->ID_Buku) }}" class="btn btn-warning btn-sm me-1">Edit</a>

                        <!-- Tombol Delete -->
                        <form action="{{ route('buku.destroy', $row->ID_Buku) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Delete</button>
                        </form>
                        @else
                        <span class="text-muted">(Login untuk aksi)</span>
                        @endauth
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $buku->links('vendor.pagination.mypage') }}
    </div>

    <div class="mt-3">
        <a href="{{ route('home') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
