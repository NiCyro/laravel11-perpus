<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mst_anggota', function (Blueprint $table) {
            $table->id('ID_Anggota');
            $table->string('Nama', 100);
            $table->string('Alamat', 150);
            $table->string('No_Telp', 20)->nullable();
            $table->string('Email', 100)->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mst_anggota');
    }
};
