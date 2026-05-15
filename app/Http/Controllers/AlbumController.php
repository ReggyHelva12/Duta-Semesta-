<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    // ================= INDEX =================
public function index()
{
    $albums = Album::latest()->get();
    return view('pages.galeri.album.index', compact('albums'));
}

    public function create()
{
    return view('pages.galeri.album.create');
}

public function store(Request $request)
{
    $request->validate([
    'nama_album' => 'required',
    'tahun' => 'required|numeric'
    ]);

    Album::create([
    'nama_album' => $request->nama_album,
    'tahun' => $request->tahun
    ]);

    return redirect()->route('galeri.album.index')
        ->with('success', 'Album berhasil ditambahkan');
}

public function edit(Album $album)
{
    return view('pages.galeri.album.edit', compact('album'));
}

public function update(Request $request, Album $album)
{
    $request->validate([
    'nama_album' => 'required',
    'tahun' => 'required|numeric'
    ]);

    $album->update([
        'nama_album' => $request->nama_album,
        'tahun' => $request->tahun
    ]);

    return redirect()->route('galeri.album.index')
        ->with('success', 'Album berhasil diupdate');
}

public function destroy(Album $album)
{
    $album->delete();

    return redirect()->route('galeri.album.index')
        ->with('success', 'Album berhasil dihapus');
}
}