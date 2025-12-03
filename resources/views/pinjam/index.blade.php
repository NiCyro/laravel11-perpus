<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjaman Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Daftar Peminjaman</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('pinjam.create') }}" class="btn btn-primary mb-3">+ Tambah Peminjaman</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Anggota</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($pinjam as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->anggota->Nama ?? '-' }}</td>
                <td>{{ $row->buku->Judul ?? '-' }}</td>
                <td>{{ $row->tgl_pinjam }}</td>
                <td>{{ $row->tgl_kembali }}</td>
                <td>
                    <a href="{{ route('pinjam.edit', $row->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('pinjam.destroy', $row->id) }}" 
                          method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $pinjam->links('vendor.pagination.bootstrap-5') }}
    </div>

    <a href="{{ route('home') }}" class="btn btn-secondary mt-3">← Kembali ke Home</a>
</div>

</body>
</html>
