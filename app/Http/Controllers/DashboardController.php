<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use App\Models\Absensi;

use App\Models\Jadwal;
use App\Models\Pengumuman;
use App\Models\KalenderAkademik;
use App\Models\TamuPesan;
use App\Models\NilaiTugas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // =========================
        // CEK LOGIN
        // =========================
        if (!Auth::check()) {
            return redirect('/login');
        }

        // =========================
        // DATA UMUM
        // =========================
        $pegawai = User::all();

        $guru = Guru::where('deleted', 0)->get();

        $kelas = Kelas::where('deleted', 0)->get();

        $siswa = Siswa::all();

        // =========================
        // STATISTIK DASHBOARD
        // =========================

        $totalSiswa = Siswa::count();

        $totalGuru = Guru::count();

        $rataNilai = round(
            NilaiTugas::avg('skor_tugas') ?? 0
        );

        // =========================
        // JADWAL HARI INI
        // =========================

        $hariIni = strtolower(
            Carbon::now()
                ->locale('id')
                ->dayName
        );

        $jadwalHariIni = Jadwal::where(
            'hari',
            $hariIni
        )->count();

        // =========================
// STATISTIK KEHADIRAN SISWA
// =========================

$hadir = Absensi::whereRaw("LOWER(status_absen) = 'hadir'")->count();

$izin = Absensi::whereRaw("LOWER(status_absen) = 'izin'")->count();

$sakit = Absensi::whereRaw("LOWER(status_absen) = 'sakit'")->count();

$tidakHadir = Absensi::whereRaw("LOWER(status_absen) = 'tidak hadir'")->count();

        // =========================
        // DATA DEFAULT
        // =========================

        $datas = [
            'pegawai'        => $pegawai,
            'guru'           => $guru,
            'kelas'          => $kelas,
            'siswa'          => $siswa,

            'totalSiswa'     => $totalSiswa,
            'totalGuru'      => $totalGuru,
            'rataNilai'      => $rataNilai,
            'jadwalHariIni'  => $jadwalHariIni,

            'hadir' => $hadir,
            'izin' => $izin,
            'sakit' => $sakit,
            'tidakHadir' => $tidakHadir,
        ];

        // =========================
        // KALENDER AKADEMIK
        // =========================

        $events = [];

        $kalender = KalenderAkademik::all();

        foreach ($kalender as $k) {

            $color = null;

            if ($k->status == 'masuk') {
                $color = '#924ACE';
            }

            if ($k->status == 'libur') {
                $color = '#68B01A';
            }

            $events[] = [
                'id'     => $k->id,
                'title'  => $k->title,
                'start'  => $k->start_date,
                'end'    => $k->end_date,
                'status' => $k->status,
                'color'  => $color
            ];
        }

        $datas['events'] = $events;

        // =========================
        // ROLE USER
        // =========================

        $role = auth()->user()->role;

        switch ($role) {

            // =====================
            // ADMIN / KEPSEK
            // =====================

            case 'admin':
            case 'kepsek':

                $currentMonth = date('m');

                $semester = $currentMonth >= '07'
                    ? 'ganjil'
                    : 'genap';

                $tahun_ajaran = $semester == 'ganjil'
                    ? now()->year . '%'
                    : '%' . now()->year;

                $existingRecord = DB::table('akademiks')
                    ->where('tahun_ajaran', 'like', $tahun_ajaran)
                    ->where('semester', $semester)
                    ->first();

                DB::statement("UPDATE akademiks SET selected = 0");

                if ($existingRecord) {

                    DB::table('akademiks')
                        ->where('tahun_ajaran', 'like', $tahun_ajaran)
                        ->where('semester', $semester)
                        ->update([
                            'selected' => 1
                        ]);

                } else {

                    DB::table('akademiks')->insert([
                        'tahun_ajaran' => now()->year . '/' . (now()->year + 1),
                        'semester'     => $semester,
                        'selected'     => 1
                    ]);
                }

                break;

            // =====================
            // GURU
            // =====================

            case 'guru':

                $myData = Guru::where(
                    'id_user',
                    auth()->user()->id
                )
                ->with('kelas')
                ->first();

                $datas['myData'] = $myData;

                break;

            // =====================
            // SISWA
            // =====================

            case 'siswa':

                $myData = Siswa::where(
                    'id_user',
                    auth()->user()->id
                )->first();

                $datas['myData'] = $myData;

                break;

            default:
                break;
        }

        // =========================
        // PENGUMUMAN
        // =========================

        $query = Pengumuman::orderBy(
            'created_at',
            'desc'
        );

        if (
            auth()->user()->role == 'admin' ||
            auth()->user()->role == 'guru'
        ) {

            $pengumumans = $query->get();

        } else {

            $pengumumans = $query
                ->where(
                    'role',
                    auth()->user()->role
                )
                ->get();
        }

        $datas['pengumumans'] = $pengumumans;

        // =========================
        // TAMU PESAN
        // =========================

        $tamu_pesans = TamuPesan::all();

        $datas['tamu_pesans'] = $tamu_pesans;

        // =========================
        // ROLE PENGUMUMAN
        // =========================

        $rolePengumuman = $pengumumans
            ->pluck('role')
            ->unique()
            ->toArray();

        // =========================
        // RETURN VIEW
        // =========================

        return view(
            'pages.dashboard.dashboard',
            ['rolePengumuman' => $rolePengumuman] + $datas
        )->with('title', 'Dashboard');
    }
}