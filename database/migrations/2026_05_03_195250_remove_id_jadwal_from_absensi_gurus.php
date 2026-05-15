<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::table('absensi_gurus', function (Blueprint $table) {
        $table->dropForeign(['id_jadwal']);
        $table->dropColumn('id_jadwal');
    });
}

public function down()
{
    Schema::table('absensi_gurus', function (Blueprint $table) {
        $table->foreignId('id_jadwal')->constrained('jadwals');
    });
}
};
