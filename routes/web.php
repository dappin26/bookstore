<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\LandingController;

// Landing Page
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/buku/{id}', [LandingController::class, 'show'])->name('guest.buku.detail')->where('id', '[0-9]+');
Route::view('/about', 'guest.about')->name('guest.about');
Route::view('/contact', 'guest.contact')->name('guest.contact');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

// Admin Login Routes
Route::get('/login/admin', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/login/admin', [AuthController::class, 'adminLogin'])->name('admin.login.post');

// Pelanggan Login Routes
Route::get('/login/pelanggan', [AuthController::class, 'showPelangganLogin'])->name('pelanggan.login');
Route::post('/login/pelanggan', [AuthController::class, 'pelangganLogin'])->name('pelanggan.login.post');

// Register Routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Logout Route
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Routes (Protected)
Route::middleware(['auth:pengguna'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->middleware('role:admin')
        ->name('admin.dashboard');
    Route::get('/pelanggan/dashboard', [DashboardController::class, 'pelanggan'])
        ->middleware('role:pelanggan')
        ->name('pelanggan.dashboard');

    // Routes untuk Admin - Kelola Buku
    Route::middleware('role:admin')->group(function () {
        Route::resource('buku', BukuController::class);
        Route::resource('kategori', KategoriController::class);
        Route::resource('pesanan', PesananController::class);
        Route::post('pesanan/{id}/proses', [PesananController::class, 'prosesPesanan'])->name('pesanan.proses');
        Route::post('pesanan/{id}/tolak', [PesananController::class, 'tolakPesanan'])->name('pesanan.tolak');
        Route::post('pesanan/{id}/kirim', [PesananController::class, 'kirimPesanan'])->name('pesanan.kirim');
        Route::post('pesanan/{id}/selesaikan', [PesananController::class, 'selesaikanPesanan'])->name('pesanan.selesaikan');
        Route::post('pesanan/{id}/batalkan', [PesananController::class, 'batalkanPesanan'])->name('pesanan.batalkan');
        Route::get('pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
        Route::get('pengguna/{id}', [PenggunaController::class, 'show'])->name('pengguna.show');

        // Chat untuk Admin
        Route::get('chat', [\App\Http\Controllers\ChatController::class, 'adminIndex'])->name('admin.chat.index');
        Route::get('chat/{userId}', [\App\Http\Controllers\ChatController::class, 'adminGetMessages'])->name('admin.chat.messages');
        Route::post('chat/{userId}', [\App\Http\Controllers\ChatController::class, 'adminSendMessage'])->name('admin.chat.send');
    });

    // Routes untuk Pelanggan
    Route::middleware('role:pelanggan')->prefix('pelanggan')->name('pelanggan.')->group(function () {
        // Katalog & Detail Buku
        Route::get('/katalog', [PelangganController::class, 'katalog'])->name('katalog');
        Route::get('/buku/{id}', [PelangganController::class, 'detailBuku'])->name('buku.detail');

        // Keranjang
        Route::get('/keranjang', [PelangganController::class, 'keranjang'])->name('keranjang');
        Route::post('/keranjang/tambah', [PelangganController::class, 'tambahKeranjang'])->name('keranjang.tambah');
        Route::post('/keranjang/update', [PelangganController::class, 'updateKeranjang'])->name('keranjang.update');
        Route::delete('/keranjang/{id}', [PelangganController::class, 'hapusKeranjang'])->name('keranjang.hapus');

        // Checkout
        Route::post('/checkout/prepare', [PelangganController::class, 'prepareCheckout'])->name('checkout.prepare');
        Route::get('/checkout', [PelangganController::class, 'checkout'])->name('checkout');
        Route::post('/checkout', [PelangganController::class, 'prosesCheckout'])->name('checkout.proses');

        // Pesanan
        Route::get('/pesanan', [PelangganController::class, 'pesanan'])->name('pesanan');
        Route::get('/pesanan/{id}', [PelangganController::class, 'detailPesanan'])->name('pesanan.detail');
        Route::post('/pesanan/{id}/batal', [PelangganController::class, 'batalkanPesanan'])->name('pesanan.batal');
        Route::post('/pesanan/{id}/selesai', [PelangganController::class, 'selesaikanPesanan'])->name('pesanan.selesai');

        // Profil
        Route::get('/profil', [PelangganController::class, 'profil'])->name('profil');
        Route::post('/profil/update', [PelangganController::class, 'updateProfil'])->name('profil.update');
        Route::post('/profil/password', [PelangganController::class, 'updatePassword'])->name('profil.password');

        // Bantuan
        Route::get('/bantuan', [PelangganController::class, 'bantuan'])->name('bantuan');

        // Chat Pelanggan-Admin
        Route::get('/chat/messages', [\App\Http\Controllers\ChatController::class, 'getMessages'])->name('chat.messages');
        Route::post('/chat/send', [\App\Http\Controllers\ChatController::class, 'sendMessage'])->name('chat.send');
    });
});
