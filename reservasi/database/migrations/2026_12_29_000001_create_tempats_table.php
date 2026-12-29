<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk membuat tabel "tempats" (pilihan area/meja makan restoran).
 */
return new class extends Migration
{
    /**
     * Membuat struktur kolom tabel tempats.
     */
    public function up()
    {
        Schema::create('tempats', function (Blueprint $table) {
            $table->id();                                     // Primary key auto-increment
            $table->string('nama', 40);                       // Nama tempat (maks. 40 karakter)
            $table->string('deskripsi', 120);                 // Deskripsi singkat (maks. 120 karakter)
            $table->integer('kapasitas');                     // Kapasitas maksimal tamu
            $table->integer('harga');                         // Biaya reservasi dalam rupiah
            $table->string('ikon', 10)->nullable()->default('🍽️'); // Ikon cadangan bila foto belum ada
            $table->timestamps();                             // Kolom created_at dan updated_at
        });
    }

    /**
     * Membatalkan migration dengan menghapus tabel tempats.
     */
    public function down()
    {
        Schema::dropIfExists('tempats');
    }
};
