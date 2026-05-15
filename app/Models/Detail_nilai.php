<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Detail_nilai extends Model
{
    use HasFactory;

    protected $table = 'detail_nilais';
    protected $fillable = [
        'id_detailnilai',
        'nilai_tugas',
        'nilai_sikap',
        'id_nilaitugas',
        'id_nilaisikap',
        'id_mapel',
        'id_guru'
    ];

    // public function daftar_pengajar()
    // {
    //     return $this->belongsTo(Daftar_pengajar::class, 'id_mapel', 'id');
    // }

    public function nilaitugas()
    {
        return $this->belongsTo(NilaiTugas::class, 'id_nilaitugas', 'id');
    }

     public function nilaisikap()
    {
        return $this->belongsTo(NilaiSikap::class, 'id_nilaisikap', 'id');
    }

    public function mapel()
    {
        return $this->belongsTo(Mapel::class, 'mapel_id', 'id');
    }
    
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru', 'id');
    }
}
