<?php

namespace Database\Seeders;

use App\Models\Siswa;
use App\Models\Data_angkatan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SyncAngkatanSeeder extends Seeder
{
    
     public function run()
    {
        $siswas = Siswa::all();

foreach ($siswas as $siswa) {
    $angkatan = Data_angkatan::where('tahun_masuk', $siswa->angkatan)->first();

    if ($angkatan) {
        $siswa->id_angkatan = $angkatan->id;
        $siswa->save();
    }
}
    }
}
