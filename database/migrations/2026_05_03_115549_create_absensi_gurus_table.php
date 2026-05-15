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
        Schema::create('absensi_gurus', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_guru')
                  ->constrained('gurus')
                  ->onDelete('cascade');

            $table->foreignId('id_jadwal')
                  ->constrained('jadwals')
                  ->onDelete('cascade');

            $table->date('tanggal');

            $table->enum('status', ['hadir', 'izin', 'sakit', 'alfa']);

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
       Schema::dropIfExists('absensi_gurus');
    }
};
