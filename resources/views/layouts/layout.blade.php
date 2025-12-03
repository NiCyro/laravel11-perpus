<!DOCTYPE html>
<html>
<head>
    <title>Perpustakaan FTIK USM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container-fluid">

    <a class="navbar-brand" href="{{ route('home') }}">📚 Perpustakaan</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('buku.*') ? 'active' : '' }}" href="{{ route('buku.index') }}">Buku</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('anggota.*') ? 'active' : '' }}" href="{{ route('anggota.index') }}">Anggota</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('pinjam.*') ? 'active' : '' }}" href="{{ route('pinjam.index') }}">Pinjam</a>
        </li>
      </ul>

      <span class="navbar-text me-3">
        👤 {{ auth()->user()->name }}
      </span>

      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn btn-outline-light" onclick="return confirm('Yakin logout?')">Logout</button>
      </form>

    </div>
  </div>
</nav>

<div class="container">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
