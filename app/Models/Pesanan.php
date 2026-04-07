<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';

    // Sesuaikan dengan nama kolom timestamp di database
    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';

    protected $fillable = [
        'id_pengguna',
        'total_harga',
        'status_pesanan',
        'alasan_penolakan',
        'bukti_pembayaran',
        'alamat_pengiriman',
        'nama_penerima',
        'telepon_penerima',
        'catatan',
        'detail_buku'
    ];

    protected $casts = [
        'total_harga' => 'decimal:2',
    ];

    // Relasi ke pengguna
    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    // Relasi ke buku (untuk pesanan lama yang menggunakan id_buku)
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'id_buku', 'id_buku');
    }
}
