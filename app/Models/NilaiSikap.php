<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiSikap extends Model
{
    use HasFactory;

    protected $table = 'nilai_sikap';

    protected $fillable = [
        'id_siswa',
        'id_guru',
        'id_akademik',
        'skor_sikap'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru', 'id');
    }

    public function akademik()
    {
        return $this->belongsTo(Akademik::class, 'id_akademik', 'id');
    }

    public function detail_nilai()
    {
        return $this->hasMany(Detail_nilai::class, 'id_nilaisikap', 'id');
    }
}