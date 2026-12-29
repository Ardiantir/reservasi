<?php

namespace Database\Seeders;

use App\Models\Tempat;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * DatabaseSeeder mengisi data awal yang dibutuhkan aplikasi:
 * 1 akun admin dan 3 contoh pilihan tempat reservasi.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Menjalankan pengisian data awal ke database tanpa menghapus data lama.
     *
     * @return void
     */
    public function run()
    {
        // Buat atau perbarui akun admin agar tidak terjadi duplikasi email
        $admin = User::updateOrCreate(
            ['email' => 'adminsaungrasa@gmail.com'],
            [
                'name' => 'Admin Saung Rasa',
                'password' => Hash::make('saungrasa123'), // Enkripsi password dengan bcrypt
            ]
        );

        // Daftar data awal pilihan tempat makan
        $contohTempat = [
            [
                'nama' => 'Meja Jendela',
                'deskripsi' => 'Meja untuk berdua dengan pemandangan luar.',
                'kapasitas' => 2,
                'harga' => 20000,
                'ikon' => '🪟',
            ],
            [
                'nama' => 'Teras Taman',
                'deskripsi' => 'Area terbuka yang sejuk di dekat taman.',
                'kapasitas' => 4,
                'harga' => 30000,
                'ikon' => '🌿',
            ],
            [
                'nama' => 'Saung Keluarga',
                'deskripsi' => 'Saung lesehan untuk makan bersama keluarga.',
                'kapasitas' => 8,
                'harga' => 50000,
                'ikon' => '👨‍👩‍👧',
            ],
        ];

        // Simpan tiap contoh tempat jika belum ada, sekaligus catat ID admin pembuatnya
        foreach ($contohTempat as $item) {
            Tempat::firstOrCreate(
                ['nama' => $item['nama']],
                array_merge($item, ['user_id' => $admin->id])
            );
        }
    }
}
