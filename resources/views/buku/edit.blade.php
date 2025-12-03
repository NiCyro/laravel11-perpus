<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Data Buku</h2>

    {{-- Error Validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('buku.update', $buku->ID_Buku) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="Judul" class="form-label">Judul :</label>
            <input type="text" id="Judul" name="Judul" 
                   class="form-control"
                   value="{{ old('Judul', $buku->Judul) }}" 
                   maxlength="100" required>
        </div>

        <div class="mb-3">
            <label for="Pengarang" class="form-label">Pengarang :</label>
            <input type="text" id="Pengarang" name="Pengarang" 
                   class="form-control"
                   value="{{ old('Pengarang', $buku->Pengarang) }}" 
                   maxlength="50" required>
        </div>

        <div class="mb-3">
            <label for="Kategori" class="form-label">Kategori :</label>
            <select id="Kategori" name="Kategori" class="form-select" required>
                @foreach ($optkategori as $key => $value)
                    <option value="{{ $key }}" 
                        {{ (old('Kategori', $buku->Kategori) == $key) ? 'selected' : '' }}>
                        {{ $value }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
