<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Data Anggota</h2>
        <a href="{{ route('anggota.create') }}" class="btn btn-primary">Tambah Anggota</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Prodi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>

                @foreach ($anggota as $index => $row)
                <tr>
                    <td>{{ $anggota->firstItem() + $index }}</td>
                    <td>{{ $row->Nim }}</td>
                    <td>{{ $row->Nama }}</td>
                    <td>{{ $row->Prodi }}</td>
                    <td>
                        <a href="{{ route('anggota.edit', $row->ID_Anggota) }}" 
                           class="btn btn-warning btn-sm me-1">Edit</a>

                        <form action="{{ route('anggota.destroy', $row->ID_Anggota) }}" 
                              method="POST" 
                              class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus?')">

                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach

            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <div class="d-flex justify-content-center mt-3">
        {{ $anggota->links('vendor.pagination.mypage') }}
    </div>

    <a href="{{ route('home') }}" class="btn btn-secondary mt-3">Kembali</a>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
