<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            // Hapus kolom perpustakaan
            $table->dropColumn(['tanggal_pinjam', 'tanggal_kembali', 'tanggal_harus_kembali']);

            // Tambah kolom e-commerce
            $table->integer('qty')->default(1);
            $table->decimal('total_harga', 12, 2);
            $table->text('alamat_pengiriman');
            $table->enum('status_pembayaran', ['pending', 'dibayar', 'gagal'])->default('pending');
            $table->enum('status_pengiriman', ['diproses', 'dikirim', 'selesai'])->nullable();

            // Update status enum untuk e-commerce
            $table->dropColumn('status');
        });

        Schema::table('pesanan', function (Blueprint $table) {
            $table->enum('status', ['pending', 'diproses', 'dikirim', 'selesai', 'dibatalkan'])->default('pending')->after('id_buku');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            // Kembalikan kolom perpustakaan
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali')->nullable();
            $table->date('tanggal_harus_kembali');

            // Hapus kolom e-commerce
            $table->dropColumn(['qty', 'total_harga', 'alamat_pengiriman', 'status_pembayaran', 'status_pengiriman']);

            // Kembalikan status enum perpustakaan
            $table->dropColumn('status');
        });

        Schema::table('pesanan', function (Blueprint $table) {
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak', 'dipinjam', 'dikembalikan'])->default('menunggu')->after('id_buku');
        });
    }
};
