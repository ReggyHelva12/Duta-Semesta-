<?php

namespace App\Http\Controllers;

use App\Models\Konten;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KontenController extends Controller
{
    // ================= INDEX =================
    public function index()
    {
        $kontens = Konten::with('album')->latest()->get();

        return view('pages.galeri.konten.index', compact('kontens'));
    }

    // ================= CREATE =================
    public function create()
    {
        return view('pages.galeri.konten.create', [
            'albums' => Album::all()
        ]);
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $request->validate([
            'nama_konten' => 'required',
            'album_id' => 'required',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:5120'
        ]);

        // upload foto
        $path = $request->file('foto')->store('konten', 'public');

        Konten::create([
            'nama_konten' => $request->nama_konten,
            'album_id' => $request->album_id,
            'foto' => $path
        ]);

        return redirect()->route('konten.index') // 🔥 FIX
            ->with('success', 'Konten berhasil ditambahkan');
    }

    // ================= EDIT =================
    public function edit(Konten $konten)
    {
        return view('pages.galeri.konten.edit', [
            'konten' => $konten,
            'albums' => Album::all()
        ]);
    }

    // ================= UPDATE =================
    public function update(Request $request, Konten $konten)
    {
        $request->validate([
            'nama_konten' => 'required',
            'album_id' => 'required',
            'foto' => 'required|image|max:5120'
            ], [
    'foto.max' => 'Ukuran foto maksimal 5MB!'
        ]);

        if ($request->hasFile('foto')) {

            if ($konten->foto && Storage::exists('public/' . $konten->foto)) {
                Storage::delete('public/' . $konten->foto);
            }

            $path = $request->file('foto')->store('konten', 'public');
            $konten->foto = $path;
        }

        $konten->update([
            'nama_konten' => $request->nama_konten,
            'album_id' => $request->album_id,
            'foto' => $konten->foto
        ]);

        return redirect()->route('konten.index') // 🔥 FIX
            ->with('success', 'Konten berhasil diupdate');
    }

    // ================= DELETE =================
    public function destroy(Konten $konten)
    {
        if ($konten->foto && Storage::exists('public/' . $konten->foto)) {
            Storage::delete('public/' . $konten->foto);
        }

        $konten->delete();

        return redirect()->route('konten.index') // 🔥 FIX
            ->with('success', 'Konten berhasil dihapus');
    }
}