<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // ================= LIST USER =================
    public function index()
    {
        return view('pages.administrasi.data-user.index', [
            'users' => User::with('guru')->get()
        ]);
    }

    // ================= UPDATE ROLE =================
    public function updateRole(Request $request)
    {
        $request->validate([
            'id_user' => 'required|exists:users,id',
            'role' => 'required|in:admin,guru'
        ]);

        $user = User::findOrFail($request->id_user);

        $user->update([
            'role' => $request->role
        ]);

        return back()->with('success', 'Role berhasil diupdate');
    }

    // ================= RESET PASSWORD =================
    public function resetPassword(Request $request)
    {
        $request->validate([
            'id_user' => 'required|exists:users,id'
        ]);

        $user = User::findOrFail($request->id_user);

        $user->update([
            'password' => Hash::make('123456')
        ]);

        return back()->with('success', 'Password direset ke: 123456');
    }

    // ================= FORM CREATE =================
    public function create()
    {
        return view('pages.administrasi.data-user.tambah');
    }

    // ================= STORE USER =================
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users,username',
            'role' => 'required|in:admin,guru'
        ]);

        User::create([
            'username' => $request->username,
            'password' => Hash::make('123456'),
            'role' => $request->role
        ]);

        return redirect()->route('users.index')
            ->with('success', 'User berhasil ditambahkan');
    }

    // ================= DELETE =================
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // 🔥 Proteksi admin utama
        if ($user->role == 'admin' && $user->id == 1) {
            return back()->with('error', 'Admin utama tidak bisa dihapus');
        }

        $user->delete();

        return back()->with('success', 'User berhasil dihapus');
    }
    
}