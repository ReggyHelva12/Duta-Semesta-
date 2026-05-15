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
        Schema::create('rapors', function (Blueprint $table) {
            $table->id();

            // RELASI UTAMA
            $table->foreignId('id_siswa')->constrained('siswas')->cascadeOnDelete();
            $table->foreignId('id_kelas')->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('id_angkatan')->constrained('data_angkatans')->cascadeOnDelete();

            // DATA AKADEMIK
            $table->year('tahun_ajaran'); // contoh: 2025

            // NILAI (bisa kamu kembangkan nanti)
            $table->float('nilai_tugas')->nullable();
            $table->float('nilai_sikap')->nullable();
            $table->float('nilai_absensi')->nullable();
            $table->float('nilai_akhir')->nullable();

            // CATATAN
            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('rapors');
    }
};
