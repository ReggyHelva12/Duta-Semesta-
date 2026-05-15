<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('absensis', function (Blueprint $table) {

            // hapus id_user lama
            $table->dropColumn('id_user');

            // tambah kolom baru
            $table->unsignedBigInteger('id_siswa')->after('role');
            $table->unsignedBigInteger('id_guru')->after('id_siswa');
            $table->date('tanggal')->after('id_guru');

            // foreign key
            $table->foreign('id_siswa')
                ->references('id')
                ->on('siswas')
                ->onDelete('cascade');

            $table->foreign('id_guru')
                ->references('id')
                ->on('gurus')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('absensis', function (Blueprint $table) {

            // hapus foreign key
            $table->dropForeign(['id_siswa']);
            $table->dropForeign(['id_guru']);

            // hapus kolom baru
            $table->dropColumn([
                'id_siswa',
                'id_guru',
                'tanggal'
            ]);

            // kembalikan id_user
            $table->unsignedBigInteger('id_user')->nullable(true);
        });
    }
};