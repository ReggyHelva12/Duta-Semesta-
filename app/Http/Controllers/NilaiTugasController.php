<?php

namespace App\Http\Controllers;

use App\Models\NilaiTugas;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Akademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NilaiTugasController extends Controller
{
    /**
     * Menampilkan data nilai
     */
    public function index()
{
    if (Auth::user()->role == 'admin') {
        $nilai = NilaiTugas::with(['siswa', 'guru', 'akademik'])->get();
    } else {
        $guru = Guru::where('id_user', Auth::id())->first();

        if (!$guru) {
            return redirect()->back()
                ->with('error', 'Akun guru belum terhubung ke data pengajar');
        }

        $nilai = NilaiTugas::with(['siswa', 'guru', 'akademik'])
            ->where('id_guru', $guru->id)
            ->get();
    }

    return view('pages.akademik.data-nilai-tugas.nilai', compact('nilai'));
}

    /**
     * Form tambah nilai
     */
    public function create()
{
    $siswa = Siswa::all();
    $akademik = Akademik::selectRaw('MIN(id) as id, tahun_ajaran')
        ->groupBy('tahun_ajaran')
        ->get();

    $guru = null;

    if (Auth::user()->role != 'admin') {
        $guru = Guru::where('id_user', Auth::id())->first();
    } else {
        $guru = Guru::all();
    }

    return view(
        'pages.akademik.data-nilai-tugas.create',
        compact('siswa', 'guru', 'akademik')
    );
}

    /**
     * Simpan nilai
     */
    public function store(Request $request)
{
    if (Auth::user()->role == 'admin') {

        $request->validate([
            'id_siswa'     => 'required',
            'id_guru'      => 'required',
            'id_akademik'  => 'required',
            'nama_mapel'   => 'required',
            'skor_tugas'   => 'required|numeric',
            'tgl_input'    => 'required|date',
        ]);

        $idGuru = $request->id_guru;

    } else {

        $request->validate([
            'id_siswa'     => 'required',
            'id_akademik'  => 'required',
            'nama_mapel'   => 'required',
            'skor_tugas'   => 'required|numeric',
            'tgl_input'    => 'required|date',
        ]);

        // ambil guru berdasarkan id_user
        $guru = Guru::where('id_user', Auth::id())->first();

        if (!$guru) {
            return redirect()->back()
                ->with('error', 'Akun guru belum terhubung ke data pengajar');
        }

        $idGuru = $guru->id;
    }

    NilaiTugas::create([
        'id_siswa'     => $request->id_siswa,
        'id_guru'      => $idGuru,
        'id_akademik'  => $request->id_akademik,
        'nama_mapel'   => $request->nama_mapel,
        'skor_tugas'   => $request->skor_tugas,
        'tgl_input'    => $request->tgl_input,
    ]);

    return redirect()
        ->route('data.nilai.index')
        ->with('success', 'Data nilai berhasil disimpan');
}

    /**
     * Detail nilai
     */
    public function show($id)
{
    $nilai = NilaiTugas::with(['siswa', 'guru', 'akademik'])->findOrFail($id);

    if (Auth::user()->role != 'admin') {
        $guru = Guru::where('id_user', Auth::id())->first();

        if (!$guru) {
            return redirect()->route('data.nilai.index')
                ->with('error', 'Akun guru belum terhubung');
        }

        if ($nilai->id_guru != $guru->id) {
            abort(403, 'Anda tidak punya akses melihat data ini');
        }
    }

    return view('pages.akademik.data-nilai-tugas.detail', compact('nilai'));
}

    /**
     * Form edit
     */
    public function edit($id)
{
    $nilai = NilaiTugas::findOrFail($id);

    if (Auth::user()->role != 'admin') {
        $guru = Guru::where('id_user', Auth::id())->first();

        if (!$guru || $nilai->id_guru != $guru->id) {
            abort(403);
        }
    }

    $siswa = Siswa::all();
    $guru = Guru::all();
    $akademik = Akademik::selectRaw('MIN(id) as id, tahun_ajaran')
        ->groupBy('tahun_ajaran')
        ->get();

    return view('pages.akademik.data-nilai-tugas.edit', compact(
        'nilai',
        'siswa',
        'guru',
        'akademik'
    ));
}

    /**
     * Update nilai
     */
    public function update(Request $request, $id)
{
    $request->validate([
        'id_siswa'     => 'required',
        'id_guru'      => 'required',
        'id_akademik'  => 'required',
        'nama_mapel'   => 'required',
        'skor_tugas'   => 'required|numeric',
        'tgl_input'    => 'required|date',
    ]);

    $nilai = NilaiTugas::findOrFail($id);

    // Jika bukan admin, cek kepemilikan data
    if (Auth::user()->role != 'admin') {
        $guru = Guru::where('id_user', Auth::id())->first();

        if (!$guru) {
            return redirect()
                ->route('data.nilai.index')
                ->with('error', 'Akun guru belum terhubung ke data pengajar');
        }

        // Guru hanya boleh update data miliknya
        if ($nilai->id_guru != $guru->id) {
            abort(403, 'Anda tidak punya akses mengubah data ini');
        }

        // Paksa id_guru tetap milik guru login
        $nilai->update([
            'id_siswa'     => $request->id_siswa,
            'id_guru'      => $guru->id,
            'id_akademik'  => $request->id_akademik,
            'nama_mapel'   => $request->nama_mapel,
            'skor_tugas'   => $request->skor_tugas,
            'tgl_input'    => $request->tgl_input,
        ]);

    } else {
        // Admin bebas update
        $nilai->update([
            'id_siswa'     => $request->id_siswa,
            'id_guru'      => $request->id_guru,
            'id_akademik'  => $request->id_akademik,
            'nama_mapel'   => $request->nama_mapel,
            'skor_tugas'   => $request->skor_tugas,
            'tgl_input'    => $request->tgl_input,
        ]);
    }

    return redirect()
        ->route('data.nilai.index')
        ->with('success', 'Nilai tugas berhasil diperbarui');
}
    /**
     * Hapus nilai
     */
    public function destroy($id)
{
    $nilai = NilaiTugas::findOrFail($id);

    if (Auth::user()->role != 'admin') {
        $guru = Guru::where('id_user', Auth::id())->first();

        if (!$guru || $nilai->id_guru != $guru->id) {
            abort(403);
        }
    }

    $nilai->delete();

    return redirect()
        ->route('data.nilai.index')
        ->with('success', 'Data berhasil dihapus');
}
}