<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ================= TAMBAH KOLOM =================
        Schema::table('siswas', function (Blueprint $table) {

            if (!Schema::hasColumn('siswas', 'nama_ortu')) {
                $table->string('nama_ortu')->nullable()->after('no_telp');
            }

            if (!Schema::hasColumn('siswas', 'pekerjaan_ortu')) {
                $table->string('pekerjaan_ortu')->nullable()->after('nama_ortu');
            }

            if (!Schema::hasColumn('siswas', 'angkatan')) {
                $table->integer('angkatan')->nullable()->after('agama');
            }
        });

        // ================= FIX DATA LAMA (OPTIONAL) =================
        // kalau sebelumnya ada status selain enum baru
        DB::statement("
            UPDATE siswas 
            SET status = 'aktif' 
            WHERE status NOT IN ('aktif','lulus','mutasi','keluar')
        ");

        // ================= UBAH ENUM =================
        DB::statement("
            ALTER TABLE siswas 
            MODIFY status ENUM('aktif','lulus','mutasi','keluar') 
            DEFAULT 'aktif'
        ");
    }

    public function down(): void
    {
        Schema::table('siswas', function (Blueprint $table) {

            if (Schema::hasColumn('siswas', 'nama_ortu')) {
                $table->dropColumn('nama_ortu');
            }

            if (Schema::hasColumn('siswas', 'pekerjaan_ortu')) {
                $table->dropColumn('pekerjaan_ortu');
            }

            if (Schema::hasColumn('siswas', 'angkatan')) {
                $table->dropColumn('angkatan');
            }
        });
    }
};