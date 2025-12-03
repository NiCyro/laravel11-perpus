<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Anggota</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* agar pagination Bootstrap muncul rapi */
        nav ul.pagination {
            justify-content: center;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Anggota</h2>
        <a href="{{ route('anggota.create') }}" class="btn btn-primary">Tambah Anggota</a>
    </div>

    {{-- Alert sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Prodi</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>

                @foreach ($anggota as $row)
                    <tr>
                        {{-- NOMOR MENGIKUTI PAGINATION --}}
                        <td>{{ $loop->iteration + ($anggota->currentPage() - 1) * $anggota->perPage() }}</td>

                        <td>{{ $row->Nim }}</td>
                        <td>{{ $row->Nama }}</td>
                        <td>{{ $row->Prodi }}</td>

                        <td>
                            <a href="{{ route('anggota.edit', $row->ID_Anggota) }}"
                               class="btn btn-warning btn-sm me-1">Edit</a>

                            <form action="{{ route('anggota.destroy', $row->ID_Anggota) }}"
                                  method="POST"
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>

    {{-- PAGINATION BOOTSTRAP --}}
    <div class="mt-3">
        {{ $anggota->links('pagination::bootstrap-5') }}
    </div>

    <a href="{{ route('home') }}" class="btn btn-secondary mt-4">Kembali ke Home</a>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
