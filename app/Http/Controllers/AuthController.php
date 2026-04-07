<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Tampilkan halaman login admin
    public function showAdminLogin()
    {
        return view('auth.login-admin');
    }

    // Proses login admin
    public function adminLogin(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        // Coba login dengan email atau username
        $pengguna = Pengguna::where(function ($query) use ($request) {
            $query->where('email', $request->email)
                ->orWhere('nama', $request->email);
        })
            ->where('role', 'admin')
            ->first();

        if ($pengguna && $request->password === $pengguna->password) {
            Auth::guard('pengguna')->login($pengguna);
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Email/Username atau password salah, atau Anda bukan admin')->withInput();
    }

    // Tampilkan halaman login pelanggan
    public function showPelangganLogin()
    {
        return view('auth.login-pelanggan');
    }

    // Proses login pelanggan
    public function pelangganLogin(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        // Coba login dengan email atau username
        $pengguna = Pengguna::where(function ($query) use ($request) {
            $query->where('email', $request->email)
                ->orWhere('nama', $request->email);
        })
            ->where('role', 'pelanggan')
            ->first();

        if ($pengguna && $request->password === $pengguna->password) {
            Auth::guard('pengguna')->login($pengguna);
            return redirect()->route('pelanggan.dashboard');
        }

        return back()->with('error', 'Email/Username atau password salah, atau Anda bukan pelanggan')->withInput();
    }

    // Tampilkan halaman login (redirect ke landing page)
    public function showLogin()
    {
        return redirect()->route('home');
    }

    // Tampilkan halaman register
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses register
    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:100',
            'email' => 'required|email|max:100|unique:pengguna,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,pelanggan'
        ]);

        $pengguna = Pengguna::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => $request->password,
            'role' => $request->role
        ]);

        Auth::guard('pengguna')->login($pengguna);

        if ($pengguna->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('pelanggan.dashboard');
        }
    }

    // Proses logout
    public function logout()
    {
        Auth::guard('pengguna')->logout();
        return redirect()->route('home');
    }
}
