<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class SpkController extends Controller
{
    public function index(Request $request)
{
    // Bobot
    $bobot = [
        'tugas' => 0.4,
        'sikap' => 0.3,
        'absensi' => 0.3,
    ];

    // ambil filter kelas
    $kelasId = $request->kelas_id;

    // query siswa
    $query = Siswa::with([
        'nilai_tugas',
        'nilai_sikap',
        'absensi',
        'kelas'
    ]);

    // FILTER BERDASARKAN KELAS
    if ($kelasId) {
        $query->where('kelas_id', $kelasId);
    }

    $siswas = $query->get();

    $data = [];

    foreach ($siswas as $siswa) {

        /*
        ==========================
        1. NILAI TUGAS
        ==========================
        */
        $nilaiTugas = $siswa->nilai_tugas->count() > 0
            ? $siswa->nilai_tugas->avg('skor_tugas')
            : 0;

        /*
        ==========================
        2. NILAI SIKAP
        ==========================
        */
        $nilaiSikap = 0;

        if ($siswa->nilai_sikap->count() > 0) {

            $totalSikap = 0;

            foreach ($siswa->nilai_sikap as $sikap) {
                $totalSikap += $this->convertSikap($sikap->skor_sikap);
            }

            $nilaiSikap = $totalSikap / $siswa->nilai_sikap->count();
        }

        /*
        ==========================
        3. ABSENSI
        ==========================
        */
        $absensi = $this->hitungAbsensi($siswa->absensi);

        $data[] = [
            'id' => $siswa->id,
            'nama' => $siswa->nama,
            'kelas' => $siswa->kelas->nama_kelas ?? '-',
            'tugas' => $nilaiTugas,
            'sikap' => $nilaiSikap,
            'absensi' => $absensi,
        ];
    }

    /*
    ==========================
    4. CARI MAX
    ==========================
    */
    $maxTugas = collect($data)->max('tugas') ?: 1;
    $maxSikap = collect($data)->max('sikap') ?: 1;
    $maxAbsensi = collect($data)->max('absensi') ?: 1;

    /*
    ==========================
    5. HITUNG SAW
    ==========================
    */
    foreach ($data as &$d) {

        $rTugas = $d['tugas'] / $maxTugas;
        $rSikap = $d['sikap'] / $maxSikap;
        $rAbsensi = $d['absensi'] / $maxAbsensi;

        $skor =
            ($bobot['tugas'] * $rTugas) +
            ($bobot['sikap'] * $rSikap) +
            ($bobot['absensi'] * $rAbsensi);

        $d['skor'] = round($skor, 4);
        $d['kategori'] = $this->kategori($d['skor']);
    }

    /*
    ==========================
    6. RANKING
    ==========================
    */
    usort($data, fn($a, $b) => $b['skor'] <=> $a['skor']);

    foreach ($data as $i => &$d) {
        $d['rank'] = $i + 1;
    }

    $top = $data[0] ?? null;

    $kelas = \App\Models\Kelas::all();

    return view('pages.spk.index', compact(
        'data',
        'top',
        'kelas',
        'kelasId'
    ));
}

    /*
    ==========================
    KONVERSI SIKAP
    ==========================
    */
    private function convertSikap($huruf)
    {
        $huruf = strtoupper(trim($huruf));

        return match ($huruf) {
            'A' => 1.0,
            'B' => 0.8,
            'C' => 0.6,
            'D' => 0.4,
            default => 0
        };
    }

    /*
    ==========================
    HITUNG ABSENSI
    ==========================
    */
    private function hitungAbsensi($absensi)
    {
        $total = count($absensi);
        $score = 0;

        foreach ($absensi as $a) {
            $score += match ($a->status_absen) {
                'hadir' => 1,
                'sakit' => 0.8,
                'izin' => 0.7,
                'tidak hadir' => 0,
                default => 0
            };
        }

        return $total > 0 ? ($score / $total) : 0;
    }

    /*
    ==========================
    KATEGORI
    ==========================
    */
    private function kategori($skor)
    {
        if ($skor >= 0.9) return 'Sangat Layak';
        if ($skor >= 0.75) return 'Layak';
        if ($skor >= 0.6) return 'Cukup';
        return 'Perlu Bimbingan';
    }
}