@extends('layouts.auth')

@section('title','Login')

@section('left')
<div class="auth-hero" aria-hidden="true">
  <h2>Selamat Datang</h2>
  <p>Silakan masuk untuk mengelola data perpustakaan.</p>

  <div class="blobs" aria-hidden="true">
    <div class="circle c1"></div>
    <div class="circle c2"></div>
    <div class="circle c3"></div>
  </div>

  <div style="opacity:0.9;font-size:13px;margin-top:6px">
    <strong>Butuh bantuan?</strong>
    <p style="margin:6px 0 0;color:rgba(255,255,255,0.9)">
      Hubungi admin jika mengalami kendala login.
    </p>
  </div>
</div>
@endsection

@section('form')
<h3>Masuk</h3>
<p class="lead">Silakan login untuk melanjutkan</p>

@if(session('error'))
  <div style="color:#b91c1c;margin-bottom:10px">{{ session('error') }}</div>
@endif
@if(session('success'))
  <div style="color:#059669;margin-bottom:10px">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('login.process') }}">
  @csrf

  <div class="form-group">
    <input class="form-control" type="email" name="email" placeholder="Alamat email" required>
  </div>

  <div class="form-group">
    <input class="form-control" type="password" name="password" placeholder="Kata sandi" required>
  </div>

  <button class="btn-submit" type="submit">Masuk</button>
</form>

{{-- Guest Mode --}}
<div style="text-align:center; margin-top:12px;">
  <a href="{{ route('guest.home') }}" class="guest-btn">
    Masuk sebagai Tamu
  </a>
</div>

<p class="small-link">
  Belum punya akun? 
  <a href="{{ route('register') }}">Daftar</a>
</p>
@endsection
