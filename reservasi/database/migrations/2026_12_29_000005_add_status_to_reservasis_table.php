<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk menambahkan kolom status pada tabel "reservasis"
 * guna mendukung alur konfirmasi dan pembatalan reservasi oleh admin.
 */
return new class extends Migration
{
    /**
     * Menambahkan kolom enum status dengan nilai awal "pending".
     */
    public function up()
    {
        Schema::table('reservasis', function (Blueprint $table) {
            // pending = menunggu, confirmed = disetujui, cancelled = dibatalkan (jadwal bisa dipesan lagi)
            $table->enum('status', ['pending', 'confirmed', 'cancelled'])
                ->default('pending')
                ->after('total');
        });
    }

    /**
     * Menghapus kolom status saat rollback.
     */
    public function down()
    {
        Schema::table('reservasis', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
