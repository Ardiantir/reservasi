<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk membuat tabel "reservasis" (data pemesanan meja pelanggan).
 */
return new class extends Migration
{
    /**
     * Membuat struktur kolom tabel reservasis.
     */
    public function up()
    {
        Schema::create('reservasis', function (Blueprint $table) {
            $table->id();                                     // Primary key auto-increment
            $table->foreignId('tempat_id')->constrained('tempats'); // Foreign key ke tabel tempats
            $table->date('tanggal');                          // Tanggal kunjungan
            $table->string('jam', 10);                        // Jam kunjungan
            $table->string('nama', 60);                       // Nama pemesan
            $table->string('hp', 15);                         // Nomor HP pemesan
            $table->string('email');                          // Email pemesan
            $table->integer('orang');                         // Jumlah tamu
            $table->string('catatan', 200)->nullable();       // Catatan tambahan (opsional)
            $table->integer('total');                         // Total biaya reservasi
            $table->timestamps();                             // Kolom created_at dan updated_at
        });
    }

    /**
     * Membatalkan migration dengan menghapus tabel reservasis.
     */
    public function down()
    {
        Schema::dropIfExists('reservasis');
    }
};
