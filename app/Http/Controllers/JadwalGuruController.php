<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Detail_jadwal;
use Illuminate\Support\Facades\Auth;

class JadwalGuruController extends Controller
{
    public function index()
    {
        /*
        ==========================
        CARI DATA GURU BERDASARKAN USER LOGIN
        ==========================
        */

        $guru = Guru::where('nama', Auth::user()->username)->first();

        if (!$guru) {
            return view('pages.dashboard.jadwal-guru', [
                'jadwals' => collect()
            ]);
        }

        /*
        ==========================
        AMBIL JADWAL
        ==========================
        */

        $jadwals = Detail_jadwal::with([
                'guru',
                'mapel',
                'jadwal.kelas',
                'jadwal.akademik'
            ])
            ->where('id_guru', $guru->id)
            ->orderBy('jam_mulai', 'asc')
            ->get();

        return view('pages.dashboard.jadwal-guru', compact('jadwals'));
    }

    public function hariIni()
    {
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

        if (!$guru) {
            return view('pages.dashboard.jadwal-guru', [
                'jadwals' => collect()
            ]);
        }

        $jadwals = Detail_jadwal::with([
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

        return view('pages.dashboard.jadwal-guru', compact('jadwals'));
    }
}