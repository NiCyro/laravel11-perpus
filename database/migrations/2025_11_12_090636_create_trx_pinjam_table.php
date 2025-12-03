<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Migration ini tidak lagi membuat tabel baru.
        // Struktur utama tabel peminjaman sudah diatur pada
        // file 2025_11_04_141802_create_pinjam_ms_table.php
        // sehingga di sini tidak perlu ada perubahan tambahan.
    }

    public function down(): void
    {
        Schema::dropIfExists('trx_pinjam');
    }
};
