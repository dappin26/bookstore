<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buku_kategori', function (Blueprint $table) {
            $table->integer('id_buku');
            $table->integer('id_kategori');

            $table->primary(['id_buku', 'id_kategori']);
            $table->index('id_buku');
            $table->index('id_kategori');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buku_kategori');
    }
};
