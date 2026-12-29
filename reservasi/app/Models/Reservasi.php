<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Reservasi merepresentasikan pemesanan meja oleh pelanggan
 * yang terhubung dengan tabel "reservasis".
 */
class Reservasi extends Model
{
    use HasFactory;

    // Daftar kolom yang boleh diisi secara massal (create/update)
    protected $fillable = [
        'tempat_id', // Foreign key ke tabel tempats
        'tanggal',   // Tanggal kunjungan reservasi
        'jam',       // Jam kedatangan (11:00, 13:00, 17:00, 19:00, atau 21:00)
        'nama',      // Nama lengkap pemesan
        'hp',        // Nomor HP pemesan (10-13 digit)
        'email',     // Alamat email pemesan
        'orang',     // Jumlah tamu yang datang
        'catatan',   // Permintaan tambahan (opsional)
        'total',     // Total biaya reservasi saat pemesanan
        'status',    // Status reservasi: pending, confirmed, atau cancelled
    ];

    /**
     * Relasi banyak ke satu: setiap reservasi memilih satu tempat.
     */
    public function tempat()
    {
        return $this->belongsTo(Tempat::class);
    }

    /**
     * Relasi satu ke satu: setiap reservasi memiliki satu data pembayaran.
     */
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }

    /**
     * Accessor untuk membuat kode tiket otomatis dari ID reservasi.
     * Contoh: id = 1 menjadi "RSV-00001".
     */
    public function getKodeAttribute()
    {
        return 'RSV-' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }
}
