<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\NilaiSikap;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Akademik;

class NilaisikapController extends Controller
{
    /**
     * Menampilkan daftar nilai sikap
     */
    public function index()
    {
        if (Auth::user()->role == 'admin') {

            $nilaisikap = NilaiSikap::with([
                'siswa',
                'guru',
                'akademik'
            ])->get();

        } else {

            $guru = Guru::where('id_user', Auth::id())->first();

            if (!$guru) {
                return redirect()->back()->with('error', 'Data guru tidak ditemukan.');
            }

            $nilaisikap = NilaiSikap::with([
                'siswa',
                'guru',
                'akademik'
            ])
            ->where('id_guru', $guru->id)
            ->get();
        }

        return view(
            'pages.akademik.data-nilai-sikap.nilai',
            compact('nilaisikap')
        );
    }

    /**
     * Form tambah
     */
    public function create()
    {
        $akademik = Akademik::selectRaw('MIN(id) as id, tahun_ajaran')
            ->groupBy('tahun_ajaran')
            ->get();

        if (Auth::user()->role == 'admin') {

            $siswa = Siswa::all();
            $guru = Guru::all();

        } else {

            $siswa = Siswa::all();

            $guru = Guru::where('id_user', Auth::id())->get();
        }

        return view(
            'pages.akademik.data-nilai-sikap.create',
            compact('siswa', 'guru', 'akademik')
        );
    }

    /**
     * Simpan data
     */
    public function store(Request $request)
    {
        if (Auth::user()->role == 'admin') {

            $request->validate([
                'id_siswa' => 'required',
                'id_guru' => 'required',
                'id_akademik' => 'required',
                'skor_sikap' => 'required|numeric'
            ]);

            $idGuru = $request->id_guru;

        } else {

            $request->validate([
                'id_siswa' => 'required',
                'id_akademik' => 'required',
                'skor_sikap' => 'required|numeric'
            ]);

            $guru = Guru::where('id_user', Auth::id())->first();

            if (!$guru) {
                return redirect()->back()->with('error', 'Data guru tidak ditemukan.');
            }

            $idGuru = $guru->id;
        }

        NilaiSikap::create([
            'id_siswa' => $request->id_siswa,
            'id_guru' => $idGuru,
            'id_akademik' => $request->id_akademik,
            'skor_sikap' => $request->skor_sikap,
        ]);

        return redirect()
            ->route('nilaisikap.index')
            ->with('success', 'Data nilai sikap berhasil ditambahkan');
    }

    /**
     * Detail
     */
    public function show($id)
    {
        $nilaisikap = NilaiSikap::with([
            'siswa',
            'guru',
            'akademik'
        ])->findOrFail($id);

        if (Auth::user()->role != 'admin') {
            $guru = Guru::where('id_user', Auth::id())->first();

            if (!$guru || $nilaisikap->id_guru != $guru->id) {
                abort(403);
            }
        }

        return view(
            'pages.akademik.data-nilai-sikap.detail',
            compact('nilaisikap')
        );
    }

    /**
     * Form edit
     */
    public function edit($id)
    {
        $nilaisikap = NilaiSikap::findOrFail($id);

        $akademik = Akademik::selectRaw('MIN(id) as id, tahun_ajaran')
            ->groupBy('tahun_ajaran')
            ->get();

        if (Auth::user()->role == 'admin') {

            $siswa = Siswa::all();
            $guru = Guru::all();

        } else {

            $guruLogin = Guru::where('id_user', Auth::id())->first();

            if (!$guruLogin || $nilaisikap->id_guru != $guruLogin->id) {
                abort(403);
            }

            $siswa = Siswa::all();
            $guru = Guru::where('id_user', Auth::id())->get();
        }

        return view(
            'pages.akademik.data-nilai-sikap.edit',
            compact('nilaisikap', 'siswa', 'guru', 'akademik')
        );
    }

    /**
     * Update
     */
    public function update(Request $request, $id)
    {
        $nilaisikap = NilaiSikap::findOrFail($id);

        if (Auth::user()->role == 'admin') {

            $request->validate([
                'id_siswa' => 'required',
                'id_guru' => 'required',
                'id_akademik' => 'required',
                'skor_sikap' => 'required|numeric'
            ]);

            $idGuru = $request->id_guru;

        } else {

            $guru = Guru::where('id_user', Auth::id())->first();

            if (!$guru || $nilaisikap->id_guru != $guru->id) {
                abort(403);
            }

            $request->validate([
                'id_siswa' => 'required',
                'id_akademik' => 'required',
                'skor_sikap' => 'required|numeric'
            ]);

            $idGuru = $guru->id;
        }

        $nilaisikap->update([
            'id_siswa' => $request->id_siswa,
            'id_guru' => $idGuru,
            'id_akademik' => $request->id_akademik,
            'skor_sikap' => $request->skor_sikap,
        ]);

        return redirect()
            ->route('nilaisikap.index')
            ->with('success', 'Data nilai sikap berhasil diperbarui');
    }

    /**
     * Hapus
     */
    public function destroy($id)
    {
        $nilaisikap = NilaiSikap::findOrFail($id);

        if (Auth::user()->role != 'admin') {
            $guru = Guru::where('id_user', Auth::id())->first();

            if (!$guru || $nilaisikap->id_guru != $guru->id) {
                abort(403);
            }
        }

        $nilaisikap->delete();

        return redirect()
            ->route('nilaisikap.index')
            ->with('success', 'Data nilai sikap berhasil dihapus');
    }
}