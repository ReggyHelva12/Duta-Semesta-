<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('nilai_sikap', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_siswa');
            $table->unsignedBigInteger('id_guru');
            $table->unsignedBigInteger('id_akademik');
            $table->string('skor_sikap');

            $table->timestamps();

            // Foreign Key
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
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai_sikap');
    }
};