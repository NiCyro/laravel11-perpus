<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mst_anggota', function (Blueprint $table) {
            $table->string('Nim', 20)->after('ID_Anggota');
            $table->string('Prodi', 50)->after('Alamat');
        });
    }

    public function down(): void
    {
        Schema::table('mst_anggota', function (Blueprint $table) {
            $table->dropColumn(['Nim', 'Prodi']);
        });
    }
};
