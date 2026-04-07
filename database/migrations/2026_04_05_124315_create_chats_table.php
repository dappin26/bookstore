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
        Schema::create('chats', function (Blueprint $table) {
            $table->id();
            $table->integer('pengirim_id');
            $table->integer('penerima_id')->nullable();
            $table->text('pesan');
            $table->boolean('is_read')->default(false);
            $table->timestamps();

            // Foreign Key relations
            $table->foreign('pengirim_id')->references('id_pengguna')->on('pengguna')->onDelete('cascade');
            $table->foreign('penerima_id')->references('id_pengguna')->on('pengguna')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chats');
    }
};
