<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk menambahkan kolom user_id pada tabel "tempats"
 * agar mencatat admin yang menambahkan data tempat.
 */
return new class extends Migration
{
    /**
     * Menambahkan kolom user_id (nullable) sebagai foreign key ke tabel users.
     */
    public function up()
    {
        Schema::table('tempats', function (Blueprint $table) {
            // nullOnDelete: jika akun admin dihapus, nilai user_id menjadi null agar data tempat tetap aman
            $table->foreignId('user_id')
                ->nullable()
                ->after('id')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    /**
     * Menghapus foreign key dan kolom user_id saat rollback.
     */
    public function down()
    {
        Schema::table('tempats', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
