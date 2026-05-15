<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilSpk extends Model
{
    use HasFactory;

    protected $table = 'hasil_spks';

    protected $fillable = [
        'id_siswa',
        'nilai_akhir',
        'ranking',
        'keterangan',
        'id_akademik'
    ];

    // 🔗 Relasi ke Siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id');
    }

    // 🔗 Relasi ke Akademik
    public function akademik()
    {
        return $this->belongsTo(Akademik::class, 'id_akademik', 'id');
    }
}