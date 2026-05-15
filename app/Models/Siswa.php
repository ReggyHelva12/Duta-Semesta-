<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Siswa extends Model
{
    use HasApiTokens, HasFactory, Notifiable;
    protected $table = 'siswas';

    protected $fillable = [
        'nik','nama','tempat_lahir','tanggal_lahir','jenis_kelamin',
    'agama','no_telp','status','kelas_id','nama_ortu',
    'pekerjaan_ortu','alamat',
     'id_angkatan','angkatan','foto'
    ];

    
    public function rapot()
    {
        return $this->hasMany(Rapor::class, 'id_siswa');
    }
    
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function data_angkatan()
    {
        return $this->belongsTo(Data_angkatan::class, 'id_angkatan', 'id');
    }

    public function nilai_tugas()
    {
        return $this->hasMany(NilaiTugas::class, 'id_siswa', 'id');
    }

    public function nilai_sikap()
    {
        return $this->hasMany(NilaiSikap::class, 'id_siswa', 'id');
    }

    public function hasil_spk()
    {
        return $this->hasMany(HasilSpk::class, 'id_siswa', 'id');
    }

    public function detail_siswa()
    {
        return $this->hasOne(Detail_siswa::class, 'id_siswa', 'id');
    }

    public function scopeFilter($query, array $filters)
    {
        $status = $filters['status'] ?? null;
        $kelas = $filters['kelas'] ?? null;

        if ($status) {
            $query->where('status', $status);
        }

        if ($kelas) {
            $query->where('id_kelas', $kelas);
        }
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'id_siswa');
    }

    public function kelas()
    {
    return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function jadwal_siswa()
    {
        return $this->hasMany(JadwalSiswa::class, 'id_siswa');
    }
}
