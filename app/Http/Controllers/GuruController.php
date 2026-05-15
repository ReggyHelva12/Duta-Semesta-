<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\User;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsersExportGuru;

class GuruController extends Controller
{
    // ================= ABSENSI =================
    public function updateAbsensi(Request $request, $id)
    {
        try {
            $absensi = Absensi::findOrFail($id);
            $absensi->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Absensi updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // ================= GET GURU BY USER =================
    public function getGuruByUser($id_user)
    {
        $guru = Guru::where('id_user', $id_user)->first();

        return response()->json([
            'success' => true,
            'data' => $guru
        ]);
    }

    // ================= GET ALL =================
    public function getGuru()
    {
        return response()->json(Guru::all());
    }

    public function getGuruNames()
    {
        return response()->json(Guru::pluck('nama'));
    }

    // ================= INDEX =================
    public function index()
    {
        $guru = Guru::where('deleted', 0)->with('user')->get();

        return view('pages.administrasi.data-guru.guru', [
            'gurus' => $guru
        ])->with('title', 'Data Guru');
    }

    // ================= CREATE =================
    public function create()
    {
        return view('pages.administrasi.data-guru.tambah', [
            'agamas' => ['islam', 'kristen', 'buddha', 'konghucu', 'hindu'],
            'status_gurus' => ['honorer', 'tetap', 'magang'],
        ])->with('title', 'Tambah Data Guru');
    }

    // ================= STORE =================
    public function store(Request $request)
    {

        $request->validate([
            'nip' => 'required|numeric|digits:16|unique:gurus,nip',
            'nama' => 'required',
            'no_telp' => 'required|unique:gurus,no_telp',
            'agama' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required',
        ]);

        // ================= BUAT USER =================
        $user = User::create([
            'username' => strtolower(str_replace(' ', '', $request->nama)),
            'email' => strtolower(str_replace(' ', '', $request->nama)).'@guru.local',
            'password' => bcrypt($request->nip),
            'role' => 'guru',
            'current_role' => 'guru'
        ]);

        // ================= FOTO =================
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('guru', 'public');
        }

        // ================= SIMPAN GURU =================
        Guru::create([
            'id_user' => $user->id, // 🔥 RELASI
            'nip' => $request->nip,
            'nama' => $request->nama,
            'no_telp' => $request->no_telp,
            'agama' => $request->agama,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'foto' => $fotoPath,
            'alamat' => json_encode($request->alamat),
        ]);

        return redirect('/administrasi/guru')
            ->with('success', 'Data guru berhasil disimpan');
    }

    // ================= EDIT =================
    public function edit(Guru $guru)
    {
        return view('pages.administrasi.data-guru.edit', [
            'guru' => $guru,
            'agamas' => ['islam', 'kristen', 'buddha', 'konghucu', 'hindu'],
            'status_gurus' => ['honorer', 'tetap', 'magang'],
        ])->with('title', 'Update Data Guru');
    }

    // ================= UPDATE =================
    public function update(Request $request, Guru $guru)
    {
        $request->validate([
            'nama' => 'required|regex:/^[a-zA-Z\s.,]+$/',
            'no_telp' => 'required|unique:gurus,no_telp,' . $guru->id,
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required',
        ]);

        // ================= FOTO =================
        if ($request->hasFile('foto')) {

            // hapus foto lama
            if ($guru->foto && Storage::exists('public/' . $guru->foto)) {
                Storage::delete('public/' . $guru->foto);
            }

            $fotoPath = $request->file('foto')->store('guru', 'public');
            $guru->foto = $fotoPath;
        }

        // ================= UPDATE GURU =================
        $guru->update([
            'nama' => $request->nama,
            'no_telp' => $request->no_telp,
            'agama' => $request->agama,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => json_encode($request->alamat),
            'status' => $request->status,
            'foto' => $guru->foto,
        ]);

        // ================= SYNC USER =================
        if ($guru->user) {
            $guru->user->update([
                'username' => $guru->nip
            ]);
        }

        return redirect('/administrasi/guru')
            ->with('success', 'Data Guru berhasil diupdate');
    }

    // ================= DELETE =================
    public function destroy(Guru $guru)
    {
        // hapus user jika ada
        if ($guru->user) {
            $guru->user->delete();
        }

        $guru->delete();

        return redirect('/administrasi/guru')
            ->with('success', 'Data Guru berhasil dihapus');
    }

    
}