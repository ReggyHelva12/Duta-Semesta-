<?php

namespace App\Http\Controllers;

use App\Models\AbsensiGuru;
use App\Models\Guru;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AbsenGuruController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN ABSENSI PENGAJAR
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $tanggalHariIni = Carbon::today()->toDateString();

        $gurus = Guru::orderBy('nama')->get();

        $absensis = AbsensiGuru::whereDate('tanggal', $tanggalHariIni)->get();

        return view('pages.akademik.absensi.absensiguru', compact(
            'gurus',
            'absensis',
            'tanggalHariIni'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN ABSENSI
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'id_guru' => 'required',
            'tanggal' => 'required|date',
            'status' => 'required'
        ]);

        AbsensiGuru::updateOrCreate(
            [
                'id_guru' => $request->id_guru,
                'tanggal' => $request->tanggal
            ],
            [
                'status' => $request->status
            ]
        );

        return redirect()
            ->route('absensi.guru')
            ->with('success', 'Absensi pengajar berhasil disimpan');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required'
        ]);

        $absensi = AbsensiGuru::findOrFail($id);

        $absensi->update([
            'status' => $request->status
        ]);

        return redirect()
            ->route('absensi.guru')
            ->with('success', 'Absensi berhasil diperbarui');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $absensi = AbsensiGuru::findOrFail($id);

        $absensi->delete();

        return redirect()
            ->route('absensi.guru')
            ->with('success', 'Absensi berhasil dihapus');
    }

    /*
    |--------------------------------------------------------------------------
    | ABSENSI HARI INI
    |--------------------------------------------------------------------------
    */
    public function hariIni()
    {
        $tanggalHariIni = Carbon::today()->toDateString();

        $absensiHariIni = AbsensiGuru::with('guru')
            ->whereDate('tanggal', $tanggalHariIni)
            ->get();

        return view('pages.akademik.absensi.absensi_hari_ini', compact(
            'absensiHariIni',
            'tanggalHariIni'
        ));
    }
}