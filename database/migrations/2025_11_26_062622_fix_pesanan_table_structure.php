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
        // Cek apakah kolom-kolom lama masih ada
        if (Schema::hasColumn('pesanan', 'tanggal_pinjam')) {
            Schema::table('pesanan', function (Blueprint $table) {
                // Hapus kolom perpustakaan jika masih ada
                $table->dropColumn(['tanggal_pinjam', 'tanggal_kembali', 'tanggal_harus_kembali']);
            });
        }

        // Hapus kolom status lama jika ada
        if (Schema::hasColumn('pesanan', 'status')) {
            Schema::table('pesanan', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }

        // Tambahkan kolom-kolom e-commerce
        Schema::table('pesanan', function (Blueprint $table) {
            if (!Schema::hasColumn('pesanan', 'qty')) {
                $table->integer('qty')->default(1)->after('id_buku');
            }
            if (!Schema::hasColumn('pesanan', 'total_harga')) {
                $table->decimal('total_harga', 12, 2)->after('qty');
            }
            if (!Schema::hasColumn('pesanan', 'alamat_pengiriman')) {
                $table->text('alamat_pengiriman')->after('total_harga');
            }
            if (!Schema::hasColumn('pesanan', 'status')) {
                $table->enum('status', ['pending', 'diproses', 'dikirim', 'selesai', 'dibatalkan'])->default('pending')->after('alamat_pengiriman');
            }
            if (!Schema::hasColumn('pesanan', 'status_pembayaran')) {
                $table->enum('status_pembayaran', ['pending', 'dibayar', 'gagal'])->default('pending')->after('status');
            }
            if (!Schema::hasColumn('pesanan', 'status_pengiriman')) {
                $table->enum('status_pengiriman', ['diproses', 'dikirim', 'selesai'])->nullable()->after('status_pembayaran');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            // Kembalikan kolom perpustakaan
            $table->date('tanggal_pinjam')->nullable();
            $table->date('tanggal_kembali')->nullable();
            $table->date('tanggal_harus_kembali')->nullable();

            // Hapus kolom e-commerce
            if (Schema::hasColumn('pesanan', 'qty')) {
                $table->dropColumn('qty');
            }
            if (Schema::hasColumn('pesanan', 'total_harga')) {
                $table->dropColumn('total_harga');
            }
            if (Schema::hasColumn('pesanan', 'alamat_pengiriman')) {
                $table->dropColumn('alamat_pengiriman');
            }
            if (Schema::hasColumn('pesanan', 'status_pembayaran')) {
                $table->dropColumn('status_pembayaran');
            }
            if (Schema::hasColumn('pesanan', 'status_pengiriman')) {
                $table->dropColumn('status_pengiriman');
            }
        });

        // Kembalikan status enum perpustakaan
        if (Schema::hasColumn('pesanan', 'status')) {
            Schema::table('pesanan', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }

        Schema::table('pesanan', function (Blueprint $table) {
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak', 'dipinjam', 'dikembalikan'])->default('menunggu');
        });
    }
};
