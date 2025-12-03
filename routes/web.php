<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PerpusController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PinjamController;
use App\Http\Controllers\AnggotaController;

// -------------------------
// Public Homepage (Guest)
// -------------------------
Route::get('/', [PerpusController::class, 'guestHome'])->name('guest.home');


// -------------------------
// Guest (Belum Login)
// -------------------------
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'login_form'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.process');

    Route::get('/register', [LoginController::class, 'register_form'])->name('register');
    Route::post('/register', [LoginController::class, 'register_process'])->name('register.process');
});


// -------------------------
// Protected Routes (Login Required)
// -------------------------
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [PerpusController::class, 'index'])->name('home');

    // Guest page bisa diakses login
    Route::get('/guest', [PerpusController::class, 'guestHome'])->name('guest.home');

    // -------------------------
    // Resource Routes
    // -------------------------
    // Untuk buku
    Route::resource('buku', BukuController::class)->except(['show']); // jika show() tidak ada

    // Untuk anggota
    Route::resource('anggota', AnggotaController::class);

    // Untuk pinjam
    Route::resource('pinjam', PinjamController::class);

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});
