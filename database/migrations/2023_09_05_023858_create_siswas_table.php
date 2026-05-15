<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('siswas', function (Blueprint $table) {
            $table->id();

            $table->string('nik')->unique();
            $table->string('nama');
            $table->string('no_telp');

            // DATA ORTU
            $table->string('nama_ortu');
            $table->string('pekerjaan_ortu')->nullable();

            // DATA SISWA
            $table->text('alamat');
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['laki-laki', 'perempuan']);
            $table->enum('agama', ['islam', 'kristen', 'hindu', 'buddha', 'konghucu']);

            // ANGKATAN (BATCH)
            $table->integer('angkatan');

            // FOTO
            $table->string('foto')->nullable();

            // STATUS
            $table->enum('status', ['yatim', 'dhuafa']);

            // RELASI
            $table->unsignedBigInteger('kelas_id')->nullable();
            $table->foreign('kelas_id')->references('id')->on('kelas')->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};
