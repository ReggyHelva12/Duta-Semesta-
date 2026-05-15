<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengumuman;

class PengumumanController extends Controller
{
    /**
     * Tampilkan halaman pengumuman
     */
    public function index()
    {
        $pengumumans = Pengumuman::latest()->get();

        return view('pages.pengumuman.index', compact('pengumumans'));
    }

    /**
     * Simpan pengumuman baru
     */
    public function store(Request $request)
{
    $request->validate([
        'title'   => 'required|string|max:255',
        'message' => 'required|string',
        'role'    => 'required|string',
    ]);

    Pengumuman::create([
        'title'   => $request->title,
        'message' => $request->message,
        'role'    => $request->role,
    ]);

    return redirect()
        ->route('pengumuman.index')
        ->with('success', 'Pengumuman berhasil ditambahkan');
}

    /**
     * Update pengumuman
     */
    public function update(Request $request, $id)
{
    $request->validate([
        'title'   => 'required|string|max:255',
        'message' => 'required|string',
        'role'    => 'required|string',
    ]);

    $pengumuman = Pengumuman::findOrFail($id);

    $pengumuman->update([
        'title'   => $request->title,
        'message' => $request->message,
        'role'    => $request->role,
    ]);

    return redirect()
        ->route('pengumuman.index')
        ->with('success', 'Pengumuman berhasil diperbarui');
}

    /**
     * Hapus pengumuman
     */
    public function destroy($id)
    {
        $pengumuman = Pengumuman::findOrFail($id);

        $pengumuman->delete();

        return redirect()
            ->route('pengumuman.index')
            ->with('success', 'Pengumuman berhasil dihapus');
    }
}