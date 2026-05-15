<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
use App\Models\Absensi;
use App\Models\Akademik;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\User;
use App\Models\Keteranganabsensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class AbsensiController extends Controller
{
    public function deleteAbsensi($id) {
        try {
            // Lakukan penghapusan data absensi berdasarkan ID
            Absensi::findOrFail($id)->delete();
    
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            // Tangani kesalahan jika terjadi
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function getAbsensiById($id) {
        try {
            // Ambil data absensi berdasarkan ID
            $absensi = Absensi::with(['siswa.kelas', 'guru'])->findOrFail($id);
    
            return response()->json(['success' => true, 'data' => $absensi]);
        } catch (\Exception $e) {
            Log::error('Error: ' . $e->getMessage());
    
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    

    public function updateAbsensi(Request $request, $id)
    {
        try {
            $absensi = Absensi::findOrFail($id);
            $absensi->update($request->all());

            return response()->json(['success' => true, 'message' => 'Absensi updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    

    public function showAbsensiSiswa(Request $request)
{
    $absensis = Absensi::all();

    // Sort absensi by Tanggal (descending)
    $absensis = $absensis->sortByDesc('created_at');

    if ($request->ajax()) {
        return response()->json($absensis);
    }

    return view('pages.akademik.absensi.absensi-siswa', compact('absensis'))->with('title', 'Absensi Siswa');
}

public function store(Request $request)
{
    if (Auth::user()->role == 'admin') {

        $request->validate([
            'id_siswa' => 'required|exists:siswas,id',
            'id_guru' => 'required|exists:gurus,id',
            'tanggal' => 'required|date',
            'status_absen' => 'required|in:hadir,sakit,izin,tidak hadir',
            'file_path' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $idGuru = $request->id_guru;

    } else {

        $request->validate([
            'id_siswa' => 'required|exists:siswas,id',
            'tanggal' => 'required|date',
            'status_absen' => 'required|in:hadir,sakit,izin,tidak hadir',
            'file_path' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $guru = Guru::where('id_user', Auth::id())->first();

        if (!$guru) {
            return redirect()->back()->with('error', 'Data guru tidak ditemukan');
        }

        $idGuru = $guru->id;
    }

    $absensi = new Absensi();

    $absensi->id_siswa = $request->id_siswa;
    $absensi->id_guru = $idGuru;
    $absensi->tanggal = $request->tanggal;
    $absensi->status_absen = $request->status_absen;
    $absensi->role = 'siswa';

    if ($request->hasFile('file_path')) {
        $file = $request->file('file_path');
        $fileName = time() . '_' . $file->getClientOriginalName();

        $path = $file->storeAs(
            'absensi_file',
            $fileName,
            'public'
        );

        $absensi->file_path = $path;
    }

    $absensi->save();

    return redirect('/akademik/data-absensi')
        ->with('success', 'Data absensi berhasil disimpan');
}

    public function index()
{
    if (Auth::user()->role == 'admin') {
        $gurus = Guru::all();
    } else {
        $gurus = Guru::where('id_user', Auth::id())->get();
    }

    return view('pages.akademik.absensi.absensi', [
        'akademiks' => Akademik::groupBy('tahun_ajaran')->get(),
        'siswas' => Siswa::all(), // semua murid tetap bisa dipilih
        'gurus' => $gurus
    ])->with('title', 'Absensi');
}

    // Tambahkan method ini di AbsensiController

public function destroy($id)
{
    $absensi = Absensi::findOrFail($id);

    // Hapus file jika ada
    if ($absensi->file_path && Storage::disk('public')->exists($absensi->file_path)) {
        Storage::disk('public')->delete($absensi->file_path);
    }

    // Hapus data absensi
    $absensi->delete();

    return redirect('/akademik/data-absensi')
        ->with('success', 'Data absensi berhasil dihapus');
}

    public function showKelasAbsensi(Request $request, $tahun_akademik, $kelas)
    {
        // return $request->selected_kelas;
        $tahun_akademik = str_replace('-', '/', $tahun_akademik);
        $kelas_list = Kelas::where('nama_kelas', 'LIKE', $kelas . ' %')->get();

        if ($request->has('selected_kelas') && $request->has('selected_semester')) {
            $akademik = Akademik::where('tahun_ajaran', $tahun_akademik)->where('semester', $request->selected_semester)->get();
            $absensis = Absensi::all()->where('id_akademik', $akademik->first()->id)->where('kelas', $request->selected_kelas);
        } else {
            $akademik = Akademik::where('tahun_ajaran', $tahun_akademik)->where('semester', 'ganjil')->get();
            $absensis = Absensi::all()->where('id_akademik', $akademik->first()->id)->where('kelas', $kelas_list->first()->id);
        }

        if (count($kelas_list) < 1 || count($akademik) < 1) {
            abort(404);
        }

        return view('pages.akademik.absensi.absensi-kelas', [
            'kelas_list' => $kelas_list,
            'selected_kelas' => $request->selected_kelas ?? null,
            'selected_semester' => $request->selected_semester ?? 'ganjil',
            'list_status' => ['tidak masuk', 'masuk', 'sakit', 'izin', 'telat'],
            'absensis' => $absensis,
        ])->with('title', 'Absensi');
    }

    public function apiUpdateAbsensi(Absensi $absensi, Request $request)
    {
        $absensi->update([
            'status_absen' => $request->status,
            'keterangan' => $request->status == 'izin' ? $request->keterangan_izin : '',
        ]);

        return back();
    }

   public function dataAbsensi(Request $request)
{
    $query = Absensi::with(['siswa', 'guru'])
        ->whereNotNull('id_siswa');

    // kalau guru hanya lihat data yang dia input
    if (auth()->user()->role == 'guru') {

        $guru = Guru::where('id_user', auth()->id())->first();

        if (!$guru) {
            return redirect()->back()
                ->with('error', 'Data guru tidak ditemukan');
        }

        $query->where('id_guru', $guru->id);
    }

    // filter tanggal
    if ($request->filled('tanggal')) {
        try {
            $tanggal = \Carbon\Carbon::parse(
                str_replace('/', '-', $request->tanggal)
            )->format('Y-m-d');

            $query->whereDate('tanggal', $tanggal);

        } catch (\Exception $e) {
        }
    }

    // filter nama siswa
    if ($request->filled('nama_siswa')) {
        $query->whereHas('siswa', function ($q) use ($request) {
            $q->where('nama', 'like', '%' . $request->nama_siswa . '%');
        });
    }

    // filter status absensi
    if ($request->filled('status_absen')) {
        $query->where('status_absen', $request->status_absen);
    }

    $absensis = $query->latest()->get();

    return view(
        'pages.akademik.absensi.data-absensi',
        compact('absensis')
    )->with('title', 'Data Absensi Murid');
}
}
