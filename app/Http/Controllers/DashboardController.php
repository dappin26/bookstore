<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengguna;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function admin()
    {
        // Hitung statistik untuk admin
        $totalBuku = Buku::count();
        $totalPelanggan = Pengguna::where('role', 'pelanggan')->count();
        $totalPetugas = Pengguna::where('role', 'petugas')->count();
        $totalAdmin = Pengguna::where('role', 'admin')->count();
        $totalUser = Pengguna::count();
        $totalStokBuku = Buku::sum('stok');
        $totalKategori = Kategori::count();

        // Data untuk chart/statistik
        $statistik = [
            'total_buku' => $totalBuku,
            'total_pelanggan' => $totalPelanggan,
            'total_petugas' => $totalPetugas,
            'total_admin' => $totalAdmin,
            'total_user' => $totalUser,
            'total_stok' => $totalStokBuku,
            'total_kategori' => $totalKategori,
            'total_pesanan' => \App\Models\Pesanan::count(), // Menggunakan model Pesanan
        ];

        // Ambil 5 pesanan terbaru untuk ditampilkan di dashboard
        $pesananTerbaru = \App\Models\Pesanan::orderBy('dibuat_pada', 'desc')->take(5)->get();

        return view('dashboard.admin', compact('statistik', 'pesananTerbaru'));
    }

    public function pelanggan()
    {
        // Hitung statistik untuk pelanggan
        $userId = auth()->guard('pengguna')->id();
        $totalBuku = Buku::count();
        $bukuTersedia = Buku::where('stok', '>', 0)->count();

        // Hitung pesanan pelanggan berdasarkan struktur tabel yang ada
        $pesananAktif = 0;
        $totalPesanan = 0;

        try {
            // Hitung pesanan aktif (menunggu dan diterima)
            $pesananAktif = DB::table('pesanan')
                ->where('id_pengguna', $userId)
                ->whereIn('status_pesanan', ['menunggu', 'diterima'])
                ->count();

            // Hitung total pesanan
            $totalPesanan = DB::table('pesanan')
                ->where('id_pengguna', $userId)
                ->count();
        } catch (\Exception $e) {
            // Jika tabel pesanan belum ada atau ada error, set ke 0
            $pesananAktif = 0;
            $totalPesanan = 0;
        }

        $statistik = [
            'total_buku' => $totalBuku,
            'buku_tersedia' => $bukuTersedia,
            'pesanan_aktif' => $pesananAktif,
            'total_pesanan' => $totalPesanan,
        ];

        // Ambil buku terbaru (6 buku)
        $buku_terbaru = Buku::where('stok', '>', 0)
            ->orderBy('id_buku', 'desc')
            ->take(6)
            ->get();

        // Ambil kategori dengan jumlah buku
        $kategori = DB::table('kategori')
            ->leftJoin('buku', 'kategori.id_kategori', '=', 'buku.id_kategori')
            ->select('kategori.*', DB::raw('COUNT(buku.id_buku) as jumlah_buku'))
            ->groupBy('kategori.id_kategori', 'kategori.nama_kategori')
            ->having('jumlah_buku', '>', 0)
            ->take(6)
            ->get();

        return view('dashboard.pelanggan', compact('statistik', 'buku_terbaru', 'kategori'));
    }
}
