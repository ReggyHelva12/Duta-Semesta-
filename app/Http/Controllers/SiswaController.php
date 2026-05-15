<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;
use App\Exports\SiswaExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    // ================= INDEX + SEARCH =================
    public function index(Request $request)
    {
        $search = $request->search;

        $siswa = Siswa::with('kelas')
            ->when($search, function ($query, $search) {
                return $query->where('nama', 'like', '%' . $search . '%');
            })
            ->whereNotIn('status', ['lulus', 'mutasi', 'keluar'])
            ->latest()
            ->get();

        $kelas = Kelas::all();

        return view('pages.administrasi.data-siswa.siswa', [
            'siswas' => $siswa,
            'kelas' => $kelas,
            'search' => $search
        ]);
    }

    // ================= CREATE =================
    public function create()
    {
        $kelas = Kelas::all();

        return view('pages.administrasi.data-siswa.tambah', [
            'list_kelas' => $kelas
        ]);
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|unique:siswas,nik',
            'nama' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required',
            'agama' => 'required',
            'no_telp' => 'required',
            'status' => 'required|in:yatim,dhuafa',
            'kelas' => 'required',
            'nama_ortu' => 'required',
            'pekerjaan_ortu' => 'nullable',
            'alamat' => 'required',
            'angkatan' => 'required|integer|min:1',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:5120'
        ], [
            'angkatan.required' => 'Angkatan wajib diisi!',
            'foto.max' => 'Ukuran foto maksimal 5MB!'
        ]);

        // upload foto
        $foto = $request->file('foto')->store('siswa', 'public');

        // simpan data
        Siswa::create([
            'nik' => $request->nik,
            'nama' => $request->nama,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'agama' => $request->agama,
            'no_telp' => $request->no_telp,
            'status' => $request->status,
            'kelas_id' => $request->kelas,
            'nama_ortu' => $request->nama_ortu,
            'pekerjaan_ortu' => $request->pekerjaan_ortu,
            'alamat' => $request->alamat,
            'angkatan' => $request->angkatan,
            'foto' => $foto
        ]);

        return redirect()->route('siswa_main')
            ->with('success', 'Data siswa berhasil ditambahkan!');
    }

    // ================= EDIT =================
    public function edit(Siswa $siswa)
    {
        $kelas = Kelas::all();

        return view('pages.administrasi.data-siswa.edit', [
            'siswa' => $siswa,
            'kelas_list' => $kelas,
        ]);
    }

    // ================= UPDATE =================
    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nik' => 'required|unique:siswas,nik,' . $siswa->id,
            'nama' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required',
            'agama' => 'required',
            'no_telp' => 'required',
            'status' => 'required|in:yatim,dhuafa',
            'kelas' => 'required',
            'alamat' => 'required',
            'nama_ortu' => 'required',
            'pekerjaan_ortu' => 'nullable',
            'angkatan' => 'required|integer|min:1',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:5120'
        ], [
            'foto.max' => 'Ukuran foto maksimal 5MB!'
        ]);

        $data = [
            'nik' => $request->nik,
            'nama' => $request->nama,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'agama' => $request->agama,
            'no_telp' => $request->no_telp,
            'status' => $request->status,
            'kelas_id' => $request->kelas,
            'alamat' => $request->alamat,
            'angkatan' => $request->angkatan,
            'nama_ortu' => $request->nama_ortu,
            'pekerjaan_ortu' => $request->pekerjaan_ortu,
        ];

        // update foto
        if ($request->hasFile('foto')) {

            // hapus foto lama
            if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
                Storage::disk('public')->delete($siswa->foto);
            }

            // upload foto baru
            $data['foto'] = $request->file('foto')->store('siswa', 'public');
        }

        $siswa->update($data);

        return redirect()->route('siswa_main')
            ->with('success', 'Data siswa berhasil diupdate!');
    }

    // ================= DELETE =================
    public function destroy(Siswa $siswa)
    {
        if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
            Storage::disk('public')->delete($siswa->foto);
        }

        $siswa->delete();

        return redirect()->route('siswa_main')
            ->with('success', 'Data siswa berhasil dihapus!');
    }

    // ================= EXPORT EXCEL =================
    public function export()
{
    $fileName = 'data_siswa.csv';

    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => "attachment; filename=$fileName",
    ];

    $callback = function () {
        $handle = fopen('php://output', 'w');

        fputcsv($handle, [
            'NIK',
            'Nama',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'Agama',
            'No Telepon',
            'Nama Ortu',
            'Pekerjaan Ortu',
            'Alamat',
            'Angkatan',
            'Status',
            'Kelas'
        ]);

        $siswas = \App\Models\Siswa::with('kelas')->get();

        foreach ($siswas as $siswa) {
            fputcsv($handle, [
                "=\"" . $siswa->nik . "\"",
                $siswa->nama,
                $siswa->tempat_lahir,
                "=\"" . \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('d/m/Y') . "\"",
                $siswa->jenis_kelamin,
                ucfirst($siswa->agama),
                "=\"" . $siswa->no_telp . "\"",
                $siswa->nama_ortu,
                $siswa->pekerjaan_ortu,
                $siswa->alamat,
                'Batch ' . $siswa->angkatan,
                ucfirst($siswa->status),
                optional($siswa->kelas)->nama_kelas ?? '-',
            ]);
        }

        fclose($handle);
    };

    return response()->stream($callback, 200, $headers);
}

    
}