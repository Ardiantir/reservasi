<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk membuat tabel "pembayarans" (data pembayaran simulasi per reservasi).
 */
return new class extends Migration
{
    /**
     * Membuat struktur kolom tabel pembayarans dengan relasi satu-ke-satu (unique).
     */
    public function up()
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();                                     // Primary key auto-increment
            // unique() memastikan satu reservasi hanya punya satu catatan pembayaran
            $table->foreignId('reservasi_id')->unique()->constrained('reservasis')->cascadeOnDelete();
            $table->string('metode', 30)->default('tunai');   // Metode pembayaran: transfer, qris, atau bayar di tempat
            $table->integer('jumlah');                        // Jumlah tagihan dalam rupiah
            $table->string('status', 30)->default('belum bayar'); // Status: "belum bayar" atau "lunas"
            $table->timestamps();                             // Kolom created_at dan updated_at
        });
    }

    /**
     * Membatalkan migration dengan menghapus tabel pembayarans.
     */
    public function down()
    {
        Schema::dropIfExists('pembayarans');
    }
};
