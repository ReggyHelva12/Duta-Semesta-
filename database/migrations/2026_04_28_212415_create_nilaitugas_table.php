<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations
     */
    public function up(): void
    {
        Schema::create('nilaitugas', function (Blueprint $table) {
            $table->id();

            // relasi ke siswa
            $table->unsignedBigInteger('id_siswa');

            // relasi ke guru
            $table->unsignedBigInteger('id_guru');

            // relasi ke akademik
            $table->unsignedBigInteger('id_akademik')->nullable();

            // nilai tugas
            $table->integer('skor_tugas');

            // tanggal input
            $table->date('tgl_input');

            // nama mata pelajaran
            $table->string('nama_mapel');

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Foreign Key
            |--------------------------------------------------------------------------
            */

            $table->foreign('id_siswa')
                ->references('id')
                ->on('siswas')
                ->onDelete('cascade');

            $table->foreign('id_guru')
                ->references('id')
                ->on('gurus')
                ->onDelete('cascade');

            $table->foreign('id_akademik')
                ->references('id')
                ->on('akademiks')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations
     */
    public function down(): void
    {
        Schema::dropIfExists('nilaitugas');
    }
};