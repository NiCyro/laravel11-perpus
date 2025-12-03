@extends('layouts.auth')

@section('title','Daftar Akun')

@section('left')
<div class="auth-hero" aria-hidden="true">
  <h2>Buat Akun</h2>
  <p>Daftar untuk mendapatkan akses penuh dalam mengelola sistem perpustakaan.</p>

  <div class="blobs" aria-hidden="true">
    <div class="circle c1"></div>
    <div class="circle c2"></div>
    <div class="circle c3"></div>
  </div>

  <div style="opacity:0.9;font-size:13px;margin-top:6px">
    <strong>Mengapa perlu daftar?</strong>
    <ul style="margin:8px 0 0 18px; padding:0; color:rgba(255,255,255,0.9)">
      <li>Kelola data buku & anggota</li>
      <li>Pantau transaksi peminjaman</li>
      <li>Akses aman dengan akun terdaftar</li>
    </ul>
  </div>
</div>
@endsection

@section('form')
<h3>Daftar Akun</h3>
<p class="lead">Isi data berikut untuk melanjutkan</p>

{{-- Placeholder Google Button --}}
<a class="btn-google" href="#" role="button" aria-label="Daftar dengan Google">
  <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google">
  Daftar dengan Google
</a>

<div class="or-sep">atau</div>

{{-- Error Notification --}}
@if($errors->any())
  <div style="color:#b91c1c;margin-bottom:10px">
    <ul style="margin:0 0 0 18px;padding:0">
      @foreach($errors->all() as $err)
        <li>{{ $err }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form method="POST" action="{{ route('register.process') }}">
  @csrf

  <div class="form-group">
    <input class="form-control" type="text" name="name" placeholder="Nama Lengkap" value="{{ old('name') }}" required>
  </div>

  <div class="form-group">
    <input class="form-control" type="email" name="email" placeholder="Alamat Email" value="{{ old('email') }}" required>
  </div>

  <div class="form-group">
    <input class="form-control" type="password" name="password" placeholder="Kata Sandi" required>
  </div>

  <div class="form-group">
    <input class="form-control" type="password" name="password_confirmation" placeholder="Ulangi Kata Sandi" required>
  </div>

  <button class="btn-submit" type="submit">Daftar Sekarang</button>
</form>

<p class="small-link">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection
