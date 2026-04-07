<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengguna;

class PenggunaController extends Controller
{
    // Menampilkan daftar user
    public function index(Request $request)
    {
        $query = Pengguna::query();

        // Filter berdasarkan role
        if ($request->has('role') && $request->role != '') {
            $query->where('role', $request->role);
        }

        // Search by nama atau email
        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $pengguna = $query->orderBy('id_pengguna', 'desc')->paginate(15);

        return view('admin.pengguna.index', compact('pengguna'));
    }

    // Menampilkan detail user
    public function show($id)
    {
        $pengguna = Pengguna::findOrFail($id);

        // Hitung pesanan user jika ada relasi
        $totalPesanan = 0;
        $totalBelanja = 0;

        // Cek apakah ada model Pesanan dan relasi
        if (class_exists('App\Models\Pesanan')) {
            $pesanan = \App\Models\Pesanan::where('id_pengguna', $id)->get();
            $totalPesanan = $pesanan->count();
            $totalBelanja = $pesanan->where('status', '!=', 'dibatalkan')->sum('total_harga');
        }

        return view('admin.pengguna.show', compact('pengguna', 'totalPesanan', 'totalBelanja'));
    }
}
