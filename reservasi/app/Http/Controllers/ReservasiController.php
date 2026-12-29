<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\Tempat;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * ReservasiController menangani alur pemesanan pelanggan (form, konfirmasi,
 * simpan beserta pembayaran simulasi, dan tiket) serta aksi admin
 * (daftar reservasi, konfirmasi, batalkan, dan tandai lunas).
 */
class ReservasiController extends Controller
{
    /**
     * Menampilkan form reservasi pelanggan.
     * Parameter query ?id=... digunakan untuk memilih tempat otomatis dari beranda.
     */
    public function create(Request $request)
    {
        return view('reservasi.form', [
            'tempats' => Tempat::all(),
            'pilihanId' => $request->query('id'),
        ]);
    }

    /**
     * Memvalidasi data pemesanan, mengecek kapasitas/jadwal bentrok,
     * lalu menyimpan sementara ke session "draf" untuk ditinjau di halaman konfirmasi.
     */
    public function konfirmasi(Request $request)
    {
        // Validasi seluruh input form reservasi dan metode pembayaran
        $data = $request->validate([
            'tempat_id' => 'required|exists:tempats,id',
            'tanggal' => 'required|date|after_or_equal:today',
            'jam' => 'required|in:11:00,13:00,17:00,19:00,21:00',
            'nama' => 'required|max:60',
            'hp' => 'required|digits_between:10,13',
            'email' => 'required|email',
            'orang' => 'required|integer|min:1',
            'catatan' => 'nullable|max:200',
            'metode' => 'required|in:transfer,qris,bayar di tempat',
        ]);

        // Pastikan jumlah tamu sesuai kapasitas dan jadwal tidak bentrok
        $tempat = $this->cek($data);
        $data['total'] = $tempat->harga; // Ambil biaya resmi dari database
        $data['status'] = 'pending';

        // Simpan sementara di session sebelum benar-benar dimasukkan ke database
        session(['draf' => $data]);

        return view('reservasi.konfirmasi', [
            'r' => new Reservasi($data),
            'tempat' => $tempat,
            'metode' => $data['metode'],
        ]);
    }

    /**
     * Menyimpan reservasi dari session "draf" ke database sekaligus membuat
     * data pembayaran simulasi berstatus "belum bayar".
     */
    public function store()
    {
        $data = session('draf');
        if (!$data) {
            return redirect('/reservasi');
        }

        // Cek ulang kapasitas & jadwal untuk menghindari bentrok sebelum disimpan
        $this->cek($data);

        // Pisahkan field metode karena disimpan di tabel pembayarans, bukan reservasis
        $metode = $data['metode'] ?? 'bayar di tempat';
        unset($data['metode']);
        $data['status'] = 'pending';

        $r = Reservasi::create($data);

        // Buat data pembayaran simulasi awal berstatus "belum bayar"
        $r->pembayaran()->create([
            'metode' => $metode,
            'jumlah' => $r->total,
            'status' => 'belum bayar',
        ]);

        // Bersihkan draf dan simpan ID tiket di session agar bisa ditampilkan di /tiket
        session()->forget('draf');
        session(['tiket' => $r->id]);

        return redirect('/tiket');
    }

    /**
     * Menampilkan halaman tiket berdasarkan ID reservasi terakhir pada session "tiket".
     */
    public function tiket()
    {
        // Eager loading relasi tempat dan pembayaran agar query lebih efisien
        $r = Reservasi::with(['tempat', 'pembayaran'])->find(session('tiket'));

        return $r
            ? view('reservasi.tiket', ['r' => $r, 'tempat' => $r->tempat, 'pembayaran' => $r->pembayaran])
            : redirect('/reservasi');
    }

    /**
     * Halaman admin: menampilkan seluruh daftar reservasi terbaru.
     */
    public function index()
    {
        $reservasis = Reservasi::with(['tempat', 'pembayaran'])->latest()->get();

        return view('admin.daftar-reservasi', ['reservasis' => $reservasis]);
    }

    /**
     * Aksi admin: mengubah status reservasi menjadi "confirmed".
     * Juga memeriksa apakah jadwalnya sudah dipakai reservasi aktif lain.
     */
    public function konfirmasiAdmin(Reservasi $reservasi)
    {
        // Cegah double-booking jika reservasi lama pernah dibatalkan lalu jadwalnya dipesan orang lain
        $bentrok = Reservasi::where('id', '!=', $reservasi->id)
            ->where('tempat_id', $reservasi->tempat_id)
            ->whereDate('tanggal', $reservasi->tanggal)
            ->where('jam', $reservasi->jam)
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($bentrok) {
            return back()->with('pesan', 'Tidak bisa dikonfirmasi, jadwal sudah dipakai reservasi lain.');
        }

        $reservasi->update(['status' => 'confirmed']);

        return back()->with('pesan', 'Reservasi ' . $reservasi->kode . ' berhasil dikonfirmasi.');
    }

    /**
     * Aksi admin: membatalkan reservasi sehingga jadwalnya dapat dipesan kembali.
     */
    public function batalkan(Reservasi $reservasi)
    {
        $reservasi->update(['status' => 'cancelled']);

        return back()->with('pesan', 'Reservasi ' . $reservasi->kode . ' dibatalkan.');
    }

    /**
     * Aksi admin: menandai status pembayaran simulasi menjadi "lunas".
     */
    public function tandaiLunas(Reservasi $reservasi)
    {
        // Reservasi yang dibatalkan tidak boleh ditandai lunas
        if ($reservasi->status === 'cancelled') {
            return back()->with('pesan', 'Reservasi yang sudah dibatalkan tidak bisa ditandai lunas.');
        }

        // Perbarui data pembayaran yang ada, atau buat baru jika belum tersedia
        if ($reservasi->pembayaran) {
            $reservasi->pembayaran->update(['status' => 'lunas']);
        } else {
            $reservasi->pembayaran()->create([
                'metode' => 'bayar di tempat',
                'jumlah' => $reservasi->total,
                'status' => 'lunas',
            ]);
        }

        return back()->with('pesan', 'Pembayaran reservasi ' . $reservasi->kode . ' ditandai lunas.');
    }

    /**
     * Helper internal untuk memeriksa kapasitas tempat dan bentrok jadwal.
     * Reservasi dengan status "cancelled" diabaikan agar slot boleh dipesan lagi.
     */
    private function cek(array $data)
    {
        $tempat = Tempat::findOrFail($data['tempat_id']);
        $pesan = null;

        if ($data['orang'] > $tempat->kapasitas) {
            $pesan = "Kapasitas maksimal {$tempat->kapasitas} orang.";
        } elseif (
            Reservasi::where('tempat_id', $tempat->id)
                ->whereDate('tanggal', $data['tanggal'])
                ->where('jam', $data['jam'])
                ->where('status', '!=', 'cancelled')
                ->exists()
        ) {
            $pesan = 'Tempat sudah dipesan pada waktu tersebut.';
        }

        // Jika ada kesalahan, kembalikan pengguna ke form reservasi beserta pesannya
        if ($pesan) {
            throw ValidationException::withMessages(['jadwal' => $pesan])->redirectTo(url('/reservasi'));
        }

        return $tempat;
    }
}
