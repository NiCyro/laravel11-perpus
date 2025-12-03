<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('mst_pinjam', function (Blueprint $table) {
        $table->date('tgl_pinjam')->nullable();
        $table->date('tgl_kembali')->nullable();
    });
}

public function down()
{
    Schema::table('mst_pinjam', function (Blueprint $table) {
        $table->dropColumn(['tgl_pinjam', 'tgl_kembali']);
    });
}

};
