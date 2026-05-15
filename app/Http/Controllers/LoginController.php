<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN LOGIN
    |--------------------------------------------------------------------------
    */
    public function login()
    {
        return view('pages.auth.login');
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES LOGIN
    |--------------------------------------------------------------------------
    */
    public function authenticating(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'role'     => 'required',
        ]);

        // CEK LOGIN
        if (!Auth::attempt([
            'username' => $request->username,
            'password' => $request->password,
        ])) {
            return back()->with('error', 'Username atau password salah!');
        }

        $request->session()->regenerate();

        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | AMBIL ROLE USER
        |--------------------------------------------------------------------------
        */
        $roles = explode(',', $user->role);

        $mappedRoles = array_map(function ($role) {
            return trim($role) === 'guru'
                ? 'pengajar'
                : trim($role);
        }, $roles);

        /*
        |--------------------------------------------------------------------------
        | VALIDASI ROLE
        |--------------------------------------------------------------------------
        */
        if (!in_array($request->role, $mappedRoles)) {
            Auth::logout();

            return back()->with(
                'error',
                'Role yang dipilih tidak sesuai dengan akun ini!'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | SET ROLE AKTIF
        |--------------------------------------------------------------------------
        */
        $currentRole = $request->role === 'pengajar'
            ? 'guru'
            : $request->role;

        /*
        |--------------------------------------------------------------------------
        | UPDATE STATUS USER
        |--------------------------------------------------------------------------
        */
        $user->update([
            'current_role' => $currentRole,
            'is_online'    => 1,
            'last_online'  => Carbon::now(),
        ]);

        // refresh data auth
        $user->refresh();

        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */
        if ($request->role === 'admin') {
            return redirect()->route('dashboard.admin');
        }

        if ($request->role === 'pengajar') {
            return redirect()->route('dashboard.guru');
        }

        return redirect('/');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */
    public function logout(Request $request)
    {
        if (Auth::check()) {
            Auth::user()->update([
                'is_online'   => 0,
                'last_online' => Carbon::now(),
            ]);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    /*
    |--------------------------------------------------------------------------
    | GANTI ROLE
    |--------------------------------------------------------------------------
    */
    public function setRole(Request $request)
    {
        $request->validate([
            'role' => 'required',
        ]);

        $user = Auth::user();

        $roles = explode(',', $user->role);

        $mappedRoles = array_map(function ($role) {
            return trim($role) === 'guru'
                ? 'pengajar'
                : trim($role);
        }, $roles);

        if (!in_array($request->role, $mappedRoles)) {
            return back()->with('error', 'Gagal mengubah role.');
        }

        $currentRole = $request->role === 'pengajar'
            ? 'guru'
            : $request->role;

        $user->update([
            'current_role' => $currentRole
        ]);

        if ($request->role === 'admin') {
            return redirect()
                ->route('dashboard.admin')
                ->with('success', 'Sekarang sebagai Admin');
        }

        return redirect()
            ->route('dashboard.guru')
            ->with('success', 'Sekarang sebagai Pengajar');
    }

    /*
    |--------------------------------------------------------------------------
    | LUPA PASSWORD
    |--------------------------------------------------------------------------
    */
    public function forgotPassword()
    {
        return view('pages.auth.lupa-password');
    }

    /*
    |--------------------------------------------------------------------------
    | SUBMIT LUPA PASSWORD
    |--------------------------------------------------------------------------
    */
    public function submitForgotPassword(Request $request)
    {
        $request->validate([
            'username' => 'required'
        ]);

        return back()->with(
            'success',
            'Permintaan reset password berhasil dikirim. Hubungi administrator.'
        );
    }
}