<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Pembayaran merepresentasikan data pembayaran simulasi
 * untuk setiap reservasi pada tabel "pembayarans".
 */
class Pembayaran extends Model
{
    use HasFactory;

    // Daftar kolom yang boleh diisi secara massal (create/update)
    protected $fillable = [
        'reservasi_id', // Foreign key unik ke tabel reservasis
        'metode',       // Metode pilihan: transfer, qris, atau bayar di tempat
        'jumlah',       // Nominal pembayaran dalam rupiah
        'status',       // Status pembayaran: "belum bayar" atau "lunas"
    ];

    /**
     * Relasi satu ke satu (kebalikan): setiap pembayaran milik satu reservasi.
     */
    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class);
    }
}
