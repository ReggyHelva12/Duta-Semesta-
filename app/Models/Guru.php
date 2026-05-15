<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guru extends Model
{
    use HasFactory;

    protected $table = "gurus";

    protected $fillable = [
        'id_user',
        'nip',
        'nama',
        'no_telp',
        'agama',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'foto'
        
    ];

    // public function daftar_mengajar()
    // {
    //     return $this->hasMany(Daftar_pengajar::class, 'id_guru', 'id');
    // }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function absensiGuru()
{
    return $this->hasMany(AbsensiGuru::class, 'id_guru');
}

    public function kelas()
    {
        return $this->hasOne(Kelas::class, 'id_guru', 'id');
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'id_guru');
    }

    public function nilaiikap(): HasMany
    {
        return $this->hasMany(NilaiSikap::class, 'id_guru', 'id');
    }

    public function nilaiTugas(): HasMany
    {
        return $this->hasMany(NilaiTugas::class, 'id_guru', 'id');
    }

    public function rapor()
    {
    return $this->hasMany(Rapor::class, 'id_guru', 'id');
    }

}
