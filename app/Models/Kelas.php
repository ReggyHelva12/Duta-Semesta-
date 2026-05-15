<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;
    protected $table = 'kelas';
    protected $fillable = [
        'id_kelas',
        'nama_kelas',
        'id_guru',
        'deleted',
    ];

    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'kelas_id', 'id');
    }
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'kelas_id', 'id_');
    }
    // public function daftar_mengajar()
    // {
    //     return $this->hasMany(Daftar_pengajar::class, 'id_kelas', 'id');
    // }
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru', 'id');
    }

    public function jadwal_siswa()
    {
        return $this->hasMany(JadwalSiswa::class, 'id_kelas');
    }

    public function rapor()
    {
        return $this->hasMany(Rapor::class, 'id_kelas');
    }
}
