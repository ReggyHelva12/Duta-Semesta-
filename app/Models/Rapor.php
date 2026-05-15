<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rapor extends Model
{
    use HasFactory;

    protected $table = 'rapors';

    protected $fillable = [
        'id_siswa',
        'id_guru',
        'id_kelas',
        'id_angkatan',
        'mapel_id',
        'tahun_ajaran',
        'nilai_absensi',
        'nilai_tugas',
        'nilai_sikap',
        'peringkat',
        'catatan'
    ];

    // Relasi ke siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    // Relasi ke kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }

    public function angkatan()
{
    return $this->belongsTo(Data_angkatan::class, 'id_angkatan');
}

    public function mapel()
    {
    return $this->belongsTo(Mapel::class, 'mapel_id');
    }

    public function guru()
{
    return $this->belongsTo(Guru::class, 'id_guru', 'id');
}
}