<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use HasFactory;

    protected $table = 'albums';

    protected $fillable = [
        'nama_album',
        'tahun'
    ];

    // 🔗 Relasi ke Konten (1 album punya banyak konten)
    public function konten()
    {
        return $this->hasMany(Konten::class, 'album_id', 'id');
    }
}