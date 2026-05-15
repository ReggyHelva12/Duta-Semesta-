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

{
    if (!Schema::hasColumn('rapors', 'mapel_id')) {
        Schema::table('rapors', function (Blueprint $table) {
            $table->unsignedBigInteger('mapel_id')->nullable();

            $table->foreign('mapel_id')
                  ->references('id')
                  ->on('mapels')
                  ->cascadeOnDelete();
        });
    }
}
    }

    public function down()
    {
        Schema::table('rapors', function (Blueprint $table) {
            //
        });
    }
};
