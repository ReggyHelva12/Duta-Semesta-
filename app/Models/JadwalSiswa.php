<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalSiswa extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Nama tabel
    |--------------------------------------------------------------------------
    */

    protected $table = 'jadwal_siswa';

    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'id_kelas',
        'id_siswa',
        'hari',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi ke tabel kelas
    |--------------------------------------------------------------------------
    */

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi ke tabel siswa
    |--------------------------------------------------------------------------
    */

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }
}