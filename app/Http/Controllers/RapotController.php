<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Rapor;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RapotController extends Controller
{
    // ===============================
    // HELPER GURU LOGIN
    // ===============================
    private function guruLogin()
    {
        return Guru::whereRaw('LOWER(nama) = ?', [strtolower(Auth::user()->username)])
        ->first();
    }

    // ===============================
    // LIST KELAS
    // ===============================
    public function index()
    {
        $kelas = Kelas::all();

        return view('pages.akademik.data-raport.kelas', compact('kelas'))
            ->with('title', 'Data Kelas');
    }

    // ===============================
    // LIST SISWA
    // ===============================
    public function siswa($id_kelas)
    {
        $kelas = Kelas::findOrFail($id_kelas);

        $siswa = Siswa::where('kelas_id', $id_kelas)->get();

        return view('pages.akademik.data-raport.index', compact(
            'kelas',
            'siswa'
        ))->with('title', 'Data Siswa');
    }

    // ===============================
    // FORM INPUT RAPOR
    // ===============================
    public function input($id_siswa)
{
    $siswa = Siswa::with('kelas')->findOrFail($id_siswa);

    $mapel = Mapel::all();

    $rapor = Rapor::with(['mapel', 'guru'])
        ->where('id_siswa', $id_siswa)
        ->get();

    $gurus = Guru::all(); // penting untuk admin

    return view('pages.akademik.data-raport.input', compact(
        'siswa',
        'mapel',
        'rapor',
        'gurus'
    ))->with('title', 'Input Rapor');
}

    // ===============================
    // SIMPAN RAPOR
    // ===============================
    public function store(Request $request)
    {
        $request->validate([
            'id_siswa'      => 'required',
            'mapel_id'      => 'required',
            'tahun_ajaran'  => 'required',
            'absen'         => 'required|numeric',
            'nilai_tugas'   => 'required|numeric',
            'nilai_sikap'   => 'required|in:A,B,C,D'
        ]);

        $siswa = Siswa::findOrFail($request->id_siswa);

        // ADMIN boleh pilih guru
        if (Auth::user()->role == 'admin') {
            $idGuru = $request->id_guru;
        } else {
            // GURU otomatis pakai dirinya sendiri
            $guru = $this->guruLogin();

            if (!$guru) {
                abort(403, 'Data guru tidak ditemukan.');
            }

            $idGuru = $guru->id;
        }

        // CEK DUPLIKAT
        $cek = Rapor::where('id_siswa', $siswa->id)
            ->where('mapel_id', $request->mapel_id)
            ->first();

        if ($cek) {
            return back()->with('error', 'Mapel ini sudah diinput!');
        }

        Rapor::create([
            'id_siswa'       => $siswa->id,
            'id_guru'        => $idGuru,
            'id_kelas'       => $siswa->kelas_id,
            'id_angkatan'    => $siswa->angkatan,
            'mapel_id'       => $request->mapel_id,
            'tahun_ajaran'   => $request->tahun_ajaran,
            'nilai_absensi'  => $request->absen,
            'nilai_tugas'    => $request->nilai_tugas,
            'nilai_sikap'    => $request->nilai_sikap,
            'catatan'        => $request->catatan,
        ]);

        return redirect()->route('rapor.index')
            ->with('success', 'Data rapor berhasil ditambahkan');
    }

    // ===============================
    // DETAIL
    // ===============================
    public function show($id)
    {
        $rapor = Rapor::with([
            'siswa',
            'kelas',
            'mapel',
            'guru'
        ])->findOrFail($id);

        return view('pages.akademik.data-raport.show', compact('rapor'));
    }

    // ===============================
    // FORM EDIT
    // ===============================
    public function edit($id)
    {
        $rapor = Rapor::with([
            'siswa',
            'guru',
            'mapel'
        ])->findOrFail($id);

        // kalau guru, hanya boleh edit miliknya
        if (Auth::user()->role == 'guru') {
            $guru = $this->guruLogin();

            if (!$guru || $rapor->id_guru != $guru->id) {
                abort(403, 'Anda tidak bisa mengedit raport guru lain.');
            }
        }

        $gurus = Guru::all();
        $mapel = Mapel::all();

        return view('pages.akademik.data-raport.edit', compact(
            'rapor',
            'gurus',
            'mapel'
        ));
    }

    // ===============================
    // UPDATE
    // ===============================
    public function update(Request $request, $id)
    {
        $request->validate([
            'tahun_ajaran'  => 'required',
            'absen'         => 'required|numeric',
            'nilai_tugas'   => 'required|numeric',
            'nilai_sikap'   => 'required|in:A,B,C,D'
        ]);

        $rapor = Rapor::findOrFail($id);

        $siswa = Siswa::findOrFail($rapor->id_siswa);

        if (Auth::user()->role == 'guru') {
            $guru = $this->guruLogin();

            if (!$guru || $rapor->id_guru != $guru->id) {
                abort(403, 'Anda tidak bisa mengupdate raport guru lain.');
            }

            $idGuru = $guru->id;
        } else {
            $idGuru = $request->id_guru;
        }

        $rapor->update([
            'id_guru'        => $idGuru,
            'id_kelas'       => $siswa->kelas_id,
            'id_angkatan'    => $siswa->angkatan,
            'tahun_ajaran'   => $request->tahun_ajaran,
            'nilai_absensi'  => $request->absen,
            'nilai_tugas'    => $request->nilai_tugas,
            'nilai_sikap'    => $request->nilai_sikap,
            'catatan'        => $request->catatan,
        ]);

        return redirect()->route('rapor.index')
            ->with('success', 'Data rapor berhasil diupdate');
    }

    // ===============================
    // HAPUS
    // ===============================
    public function destroy($id)
    {
        $rapor = Rapor::findOrFail($id);

        if (Auth::user()->role == 'guru') {
            $guru = $this->guruLogin();

            if (!$guru || $rapor->id_guru != $guru->id) {
                abort(403, 'Anda tidak bisa menghapus raport guru lain.');
            }
        }

        $rapor->delete();

        return redirect()->route('rapor.index')
            ->with('success', 'Data rapor berhasil dihapus');
    }

    // ===============================
    // CETAK PDF
    // ===============================
    public function cetak($id)
{
    $rapor = Rapor::with(['siswa', 'kelas', 'mapel', 'guru'])
        ->findOrFail($id);

    $bobot = [
        'tugas' => 0.4,
        'sikap' => 0.3,
        'absensi' => 0.3,
    ];

    // ambil hanya siswa di kelas yang sama
    $siswas = Siswa::with(['nilai_tugas', 'nilai_sikap', 'absensi'])
        ->where('kelas_id', $rapor->id_kelas)
        ->get();

    $data = [];

    foreach ($siswas as $siswa) {

        // rata-rata tugas
        $nilaiTugas = $siswa->nilai_tugas->count() > 0
            ? $siswa->nilai_tugas->avg('skor_tugas')
            : 0;

        // rata-rata sikap
        $nilaiSikap = 0;

        if ($siswa->nilai_sikap->count() > 0) {
            $totalSikap = 0;

            foreach ($siswa->nilai_sikap as $sikap) {
                $totalSikap += match ($sikap->skor_sikap) {
                    'A' => 1,
                    'B' => 0.8,
                    'C' => 0.6,
                    'D' => 0.4,
                    default => 0
                };
            }

            $nilaiSikap = $totalSikap / $siswa->nilai_sikap->count();
        }

        // absensi
        $hadir = $siswa->absensi->where('status', 'hadir')->count();
        $totalAbsen = $siswa->absensi->count();

        $nilaiAbsensi = $totalAbsen > 0
            ? $hadir / $totalAbsen
            : 0;

        $data[] = [
            'id_siswa' => $siswa->id,
            'nama' => $siswa->nama,
            'tugas' => $nilaiTugas,
            'sikap' => $nilaiSikap,
            'absensi' => $nilaiAbsensi,
        ];
    }

    // normalisasi
    $maxTugas = collect($data)->max('tugas') ?: 1;
    $maxSikap = collect($data)->max('sikap') ?: 1;
    $maxAbsensi = collect($data)->max('absensi') ?: 1;

    foreach ($data as &$d) {
        $rTugas = $d['tugas'] / $maxTugas;
        $rSikap = $d['sikap'] / $maxSikap;
        $rAbsensi = $d['absensi'] / $maxAbsensi;

        $skor =
            ($bobot['tugas'] * $rTugas) +
            ($bobot['sikap'] * $rSikap) +
            ($bobot['absensi'] * $rAbsensi);

        $d['skor'] = round($skor, 4);
    }

    // ranking
    usort($data, fn($a, $b) => $b['skor'] <=> $a['skor']);

    $peringkat = '-';

    foreach ($data as $index => $d) {
        if ($d['id_siswa'] == $rapor->id_siswa) {
            $peringkat = $index + 1;
            break;
        }
    }

    $totalSiswa = count($data);

    $pdf = Pdf::loadView(
        'pages.akademik.data-raport.pdf',
        compact('rapor', 'peringkat', 'totalSiswa')
    );

    return $pdf->stream('raport.pdf');
}
}