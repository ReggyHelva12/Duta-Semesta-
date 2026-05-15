<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TamuPesan extends Model
{
    use HasFactory;

    protected $table = 'tamu_tabel';

    protected $fillable = [
        'nama',
        'alamat',
        'Opsi_Tujuan',
        'Keterangan',
        'Opsi_lanjutan',
        'user_id',
        'status'
    ];
}