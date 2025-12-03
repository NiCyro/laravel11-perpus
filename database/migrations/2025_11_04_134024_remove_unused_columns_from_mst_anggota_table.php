<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mst_anggota', function (Blueprint $table) {
            // Cek dulu kalau kolomnya ada baru dihapus agar tidak error
            if (Schema::hasColumn('mst_anggota', 'Alamat')) {
                $table->dropColumn('Alamat');
            }
            if (Schema::hasColumn('mst_anggota', 'No_Telp')) {
                $table->dropColumn('No_Telp');
            }
            if (Schema::hasColumn('mst_anggota', 'Email')) {
                $table->dropColumn('Email');
            }
        });
    }

    public function down(): void
    {
        Schema::table('mst_anggota', function (Blueprint $table) {
            $table->string('Alamat', 150)->nullable();
            $table->string('No_Telp', 20)->nullable();
            $table->string('Email', 100)->nullable();
        });
    }
};
