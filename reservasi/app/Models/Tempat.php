<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Tempat merepresentasikan pilihan area/meja makan di restoran
 * yang terhubung dengan tabel "tempats".
 */
class Tempat extends Model
{
    use HasFactory;

    // Daftar kolom yang boleh diisi secara massal (create/update)
    protected $fillable = [
        'user_id',    // ID admin yang menambahkan tempat
        'nama',       // Nama area/meja, contoh: Meja Jendela
        'deskripsi',  // Penjelasan singkat mengenai tempat
        'kapasitas',  // Jumlah maksimal orang
        'harga',      // Biaya reservasi dalam rupiah
        'ikon',       // Emoji ikon cadangan jika foto belum tersedia
    ];

    /**
     * Relasi banyak ke satu: tempat ditambahkan oleh seorang user (admin).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi satu ke banyak: satu tempat dapat memiliki banyak data reservasi.
     */
    public function reservasis()
    {
        return $this->hasMany(Reservasi::class);
    }
}
