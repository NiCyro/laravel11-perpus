<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mst_anggota', function (Blueprint $table) {
            $table->dropColumn(['No_Telp', 'Email']);
        });
    }

    public function down(): void
    {
        Schema::table('mst_anggota', function (Blueprint $table) {
            $table->string('No_Telp', 20)->nullable();
            $table->string('Email', 100)->unique()->nullable();
        });
    }
};
