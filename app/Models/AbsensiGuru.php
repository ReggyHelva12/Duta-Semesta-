<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AbsensiGuru extends Model
{
    use HasFactory;

    protected $table = 'absensi_gurus';

    protected $fillable = [
        'id_guru',
        'tanggal',
        'status'
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI
    |--------------------------------------------------------------------------
    */

    // Relasi ke guru
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru');
    }

    /*
    |--------------------------------------------------------------------------
    | OPTIONAL (biar blade lebih clean 🔥)
    |--------------------------------------------------------------------------
    */

    // Alternatif: samakan dengan absensi siswa
    public function user()
    {
        return $this->belongsTo(Guru::class, 'id_guru');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSOR (biar otomatis format tanggal)
    |--------------------------------------------------------------------------
    */

    public function getTanggalFormatAttribute()
    {
        return \Carbon\Carbon::parse($this->tanggal)->format('d-m-Y');
    }
}