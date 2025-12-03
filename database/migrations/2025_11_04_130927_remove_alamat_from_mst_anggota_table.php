<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    if (Schema::hasColumn('mst_anggota', 'Alamat')) {
        Schema::table('mst_anggota', function (Blueprint $table) {
            $table->dropColumn('Alamat');
        });
    }
}
};