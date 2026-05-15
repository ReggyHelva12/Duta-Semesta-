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
    if (!Schema::hasColumn('siswas', 'id_angkatan')) {
        Schema::table('siswas', function (Blueprint $table) {
            $table->unsignedBigInteger('id_angkatan')->nullable();

            $table->foreign('id_angkatan')
                  ->references('id')
                  ->on('data_angkatans')
                  ->nullOnDelete();
        });
    }
}

public function down()
{
    Schema::table('siswas', function (Blueprint $table) {
        $table->dropForeign(['id_angkatan']);
        $table->dropColumn('id_angkatan');
    });
}
};
