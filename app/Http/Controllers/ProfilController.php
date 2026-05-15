<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $myData = null;

        // Jika guru / pengajar
        if ($user->hasRole('guru')) {
            $myData = Guru::where('id_user', $user->id)
                ->with('kelas')
                ->first();
        }

        return view('pages.profil.index', compact('myData', 'user'));
    }
}