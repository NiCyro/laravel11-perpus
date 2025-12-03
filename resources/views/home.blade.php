@extends('layouts.layout')

@section('content')

<div class="card shadow p-4">
    <h3 class="mb-3">📚 Aplikasi Perpustakaan FTIK USM</h3>

    <p>Selamat datang, <strong>{{ auth()->user()->name }}</strong> 👋</p>

    <hr>

    <p class="mb-2">Silakan pilih menu berikut:</p>

    <div class="list-group">
        <a href="{{ route('buku.index') }}" class="list-group-item list-group-item-action">
            📘 Kelola Data Buku
        </a>
        <a href="{{ route('anggota.index') }}" class="list-group-item list-group-item-action">
            👥 Kelola Data Anggota
        </a>
        <a href="{{ route('pinjam.create') }}" class="list-group-item list-group-item-action">
            🔄 Transaksi Pinjam
        </a>
    </div>
</div>

@endsection
