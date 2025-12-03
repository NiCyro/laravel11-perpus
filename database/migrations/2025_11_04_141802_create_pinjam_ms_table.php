<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel utama untuk transaksi peminjaman
        Schema::create('mst_pinjam', function (Blueprint $table) {
            $table->id('ID_Pinjam');
            $table->unsignedBigInteger('anggota_id');
            $table->unsignedBigInteger('buku_id');
            $table->date('tgl_pinjam');
            $table->date('tgl_kembali')->nullable();
            $table->timestamps();

            // Relasi ke tabel anggota dan buku
            $table->foreign('anggota_id')
                ->references('ID_Anggota')
                ->on('mst_anggota')
                ->onDelete('cascade');

            $table->foreign('buku_id')
                ->references('ID_Buku')
                ->on('mst_buku')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trx_pinjam');
    }
};
