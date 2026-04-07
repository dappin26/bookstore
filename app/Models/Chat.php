<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    use HasFactory;

    protected $fillable = [
        'pengirim_id',
        'penerima_id',
        'pesan',
        'is_read',
    ];

    public function pengirim()
    {
        return $this->belongsTo(Pengguna::class, 'pengirim_id', 'id_pengguna');
    }

    public function penerima()
    {
        return $this->belongsTo(Pengguna::class, 'penerima_id', 'id_pengguna');
    }
}
