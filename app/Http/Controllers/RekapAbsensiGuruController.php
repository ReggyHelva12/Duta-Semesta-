<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;
use App\Models\AbsensiGuru;
use Carbon\Carbon;

class RekapAbsensiGuruController extends Controller
{
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | FILTER
        |--------------------------------------------------------------------------
        */
        $bulanDipilih = $request->bulan
            ? Carbon::parse($request->bulan)
            : Carbon::now();

        $search = $request->search;

        $bulan = $bulanDipilih->month;
        $tahun = $bulanDipilih->year;

        /*
        |--------------------------------------------------------------------------
        | QUERY GURU + SEARCH
        |--------------------------------------------------------------------------
        */
        $queryGuru = Guru::when($search, function ($query) use ($search) {
            $query->where('nama', 'like', '%' . $search . '%');
        });

        $totalGuru = $queryGuru->count();

        /*
        |--------------------------------------------------------------------------
        | DATA ABSENSI BULAN INI
        |--------------------------------------------------------------------------
        */
        $absensiBulanIni = AbsensiGuru::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | SUMMARY CARDS
        |--------------------------------------------------------------------------
        */
        $totalHadir = $absensiBulanIni->where('status', 'hadir')->count();
        $totalIzin  = $absensiBulanIni->where('status', 'izin')->count();
        $totalSakit = $absensiBulanIni->where('status', 'sakit')->count();
        $totalAlpha = $absensiBulanIni->where('status', 'alfa')->count();

        /*
        |--------------------------------------------------------------------------
        | CHART HARIAN
        |--------------------------------------------------------------------------
        */
        $jumlahHari = $bulanDipilih->daysInMonth;

        $chartLabels = [];
        $chartHadir = [];
        $chartIzin = [];
        $chartSakit = [];
        $chartAlpha = [];

        for ($i = 1; $i <= $jumlahHari; $i++) {
            $chartLabels[] = $i;

            $tanggal = Carbon::create($tahun, $bulan, $i)->format('Y-m-d');

            $chartHadir[] = AbsensiGuru::whereDate('tanggal', $tanggal)
                ->where('status', 'hadir')
                ->count();

            $chartIzin[] = AbsensiGuru::whereDate('tanggal', $tanggal)
                ->where('status', 'izin')
                ->count();

            $chartSakit[] = AbsensiGuru::whereDate('tanggal', $tanggal)
                ->where('status', 'sakit')
                ->count();

            $chartAlpha[] = AbsensiGuru::whereDate('tanggal', $tanggal)
                ->where('status', 'alfa')
                ->count();
        }

        /*
        |--------------------------------------------------------------------------
        | REKAP PER GURU
        |--------------------------------------------------------------------------
        */
        $rekapGuru = $queryGuru
            ->withCount([
                'absensiGuru as hadir_count' => function ($q) use ($bulan, $tahun) {
                    $q->whereMonth('tanggal', $bulan)
                        ->whereYear('tanggal', $tahun)
                        ->where('status', 'hadir');
                },

                'absensiGuru as izin_count' => function ($q) use ($bulan, $tahun) {
                    $q->whereMonth('tanggal', $bulan)
                        ->whereYear('tanggal', $tahun)
                        ->where('status', 'izin');
                },

                'absensiGuru as sakit_count' => function ($q) use ($bulan, $tahun) {
                    $q->whereMonth('tanggal', $bulan)
                        ->whereYear('tanggal', $tahun)
                        ->where('status', 'sakit');
                },

                'absensiGuru as alpha_count' => function ($q) use ($bulan, $tahun) {
                    $q->whereMonth('tanggal', $bulan)
                        ->whereYear('tanggal', $tahun)
                        ->where('status', 'alfa');
                },
            ])
            ->get();

        /*
        |--------------------------------------------------------------------------
        | HITUNG PERSENTASE
        |--------------------------------------------------------------------------
        */
        foreach ($rekapGuru as $guru) {
            $totalKerja =
                $guru->hadir_count +
                $guru->izin_count +
                $guru->sakit_count +
                $guru->alpha_count;

            $guru->total_hari_kerja = $totalKerja;

            $guru->persentase = $totalKerja > 0
                ? round(($guru->hadir_count / $totalKerja) * 100, 1)
                : 0;
        }

        return view('pages.akademik.absensi.rekap', compact(
            'bulanDipilih',
            'search',
            'totalGuru',
            'totalHadir',
            'totalIzin',
            'totalSakit',
            'totalAlpha',
            'chartLabels',
            'chartHadir',
            'chartIzin',
            'chartSakit',
            'chartAlpha',
            'rekapGuru'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL PER GURU
    |--------------------------------------------------------------------------
    */
    public function detail($id, Request $request)
    {
        $bulanDipilih = $request->bulan
            ? Carbon::parse($request->bulan)
            : Carbon::now();

        $bulan = $bulanDipilih->month;
        $tahun = $bulanDipilih->year;

        $guru = Guru::findOrFail($id);

        $detailAbsensi = AbsensiGuru::where('id_guru', $id)
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('pages.akademik.absensi.detailrekap', compact(
            'guru',
            'detailAbsensi',
            'bulanDipilih'
        ));
    }
}