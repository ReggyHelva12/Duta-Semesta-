<?php

namespace Database\Seeders;
use App\Models\Akademik;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AkademikSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
{
    for ($tahun = 2026; $tahun <= 2030; $tahun++) {

        $tahunAjaran = $tahun . '/' . ($tahun + 1);

        Akademik::firstOrCreate([
            'tahun_ajaran' => $tahunAjaran
        ]);
    }
}
}
