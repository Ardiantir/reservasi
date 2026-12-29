<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\Tempat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * TempatController mengelola tampilan beranda pelanggan serta operasi CRUD
 * (Tambah, Lihat, Ubah, Hapus) pilihan tempat makan oleh admin.
 */
class TempatController extends Controller
{
    /**
     * Menampilkan halaman beranda pelanggan beserta seluruh pilihan tempat.
     */
    public function beranda()
    {
        return view('landing.index', ['tempats' => Tempat::all()]);
    }

    /**
     * Menampilkan tabel kelola pilihan tempat pada halaman admin.
     */
    public function index()
    {
        return view('admin.tempat.index', ['tempats' => Tempat::all()]);
    }

    /**
     * Menampilkan form tambah tempat baru dengan model Tempat kosong.
     */
    public function create()
    {
        return view('admin.tempat.form', ['tempat' => new Tempat()]);
    }

    /**
     * Menampilkan form edit dengan data tempat yang dipilih.
     */
    public function edit(Tempat $tempat)
    {
        return view('admin.tempat.form', ['tempat' => $tempat]);
    }

    /**
     * Memvalidasi input form tempat (dipakai bersama oleh store dan update).
     */
    private function validasi(Request $request)
    {
        return $request->validate([
            'nama' => 'required|max:40',
            'deskripsi' => 'required|max:120',
            'kapasitas' => 'required|integer|min:1|max:50',
            'harga' => 'required|integer|min:0',
            'ikon' => 'nullable|max:10',
        ]);
    }

    /**
     * Menyimpan tempat baru ke database sekaligus mencatat ID admin pembuatnya.
     */
    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['ikon'] = $data['ikon'] ?: '🍽️'; // Pakai ikon default jika kosong
        $data['user_id'] = Auth::id();           // Catat admin yang sedang login

        Tempat::create($data);

        return redirect('/kelola')->with('pesan', 'Data ditambahkan.');
    }

    /**
     * Memperbarui data tempat yang sudah ada di database.
     */
    public function update(Request $request, Tempat $tempat)
    {
        $data = $this->validasi($request);
        $data['ikon'] = $data['ikon'] ?: '🍽️';

        $tempat->update($data);

        return redirect('/kelola')->with('pesan', 'Data diperbarui.');
    }

    /**
     * Menghapus tempat jika belum pernah memiliki data reservasi.
     */
    public function destroy(Tempat $tempat)
    {
        // Cegah penghapusan agar riwayat reservasi yang terhubung tetap utuh
        if (Reservasi::where('tempat_id', $tempat->id)->exists()) {
            return back()->with('pesan', 'Tidak bisa dihapus, tempat ini sudah punya reservasi.');
        }

        $tempat->delete();

        return back()->with('pesan', 'Data dihapus.');
    }
}
