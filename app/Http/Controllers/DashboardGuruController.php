<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\KalenderAkademik;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Pengumuman;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Detail_jadwal;
use Illuminate\Support\Facades\Auth;

class DashboardGuruController extends Controller
{
    public function index()
    {
        /*
        =========================
        CARD STATISTIK
        =========================
        */
        $totalKelas = Kelas::count();
        $totalMurid = Siswa::count();
        $totalMapel = Mapel::count();

        /*
        =========================
        KEHADIRAN
        =========================
        */
        $tanggalTerbaru = Absensi::max('tanggal');

        $kehadiranHariIni = 0;
        $totalAbsensiHariIni = 0;
        $totalHadir = 0;

        if ($tanggalTerbaru) {
            $totalAbsensiHariIni = Absensi::whereDate('tanggal', $tanggalTerbaru)
                ->whereNotNull('id_siswa')
                ->count();

            $totalHadir = Absensi::whereDate('tanggal', $tanggalTerbaru)
                ->whereNotNull('id_siswa')
                ->where('status_absen', 'hadir')
                ->count();

            if ($totalAbsensiHariIni > 0) {
                $kehadiranHariIni = round(
                    ($totalHadir / $totalAbsensiHariIni) * 100
                );
            }
        }

        /*
        =========================
        KALENDER AKADEMIK
        =========================
        */
        $kalender = KalenderAkademik::orderBy('start_date', 'asc')->get();

        /*
        =========================
        PENGUMUMAN
        =========================
        */
        $pengumuman = Pengumuman::where(function ($query) {
            $query->where('role', 'guru')
                ->orWhere('role', 'all');
        })
        ->latest()
        ->take(5)
        ->get();

        /*
        =========================
        JADWAL HARI INI
        =========================
        */
        $hariList = [
            'minggu',
            'senin',
            'selasa',
            'rabu',
            'kamis',
            'jumat',
            'sabtu'
        ];

        $hariIni = $hariList[now()->dayOfWeek];

        $guru = Guru::where('nama', Auth::user()->username)->first();

        $jadwalHariIni = collect();

        if ($guru) {
            $jadwalHariIni = Detail_jadwal::with([
                    'guru',
                    'mapel',
                    'jadwal.kelas',
                    'jadwal.akademik'
                ])
                ->where('id_guru', $guru->id)
                ->whereHas('jadwal', function ($query) use ($hariIni) {
                    $query->whereRaw('LOWER(hari) = ?', [$hariIni]);
                })
                ->orderBy('jam_mulai', 'asc')
                ->get();
        }

        return view('pages.dashboard.guru', compact(
            'totalKelas',
            'totalMurid',
            'totalMapel',
            'kehadiranHariIni',
            'totalHadir',
            'totalAbsensiHariIni',
            'kalender',
            'pengumuman',
            'jadwalHariIni'
        ));
    }
}