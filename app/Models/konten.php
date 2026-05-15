<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Konten extends Model
{
    use HasFactory;

    protected $table = 'kontens';

    protected $fillable = [
        'nama_konten',
        'foto',
        'album_id'
    ];

    // 🔗 Relasi ke Album (banyak konten milik 1 album)
    public function album()
    {
        return $this->belongsTo(Album::class, 'album_id');
    }
}