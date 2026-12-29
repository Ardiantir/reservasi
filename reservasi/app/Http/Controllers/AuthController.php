<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * AuthController menangani proses autentikasi (login dan logout) untuk admin.
 */
class AuthController extends Controller
{
    /**
     * Menampilkan halaman form login admin.
     */
    public function form() { return view('auth.login'); }

    /**
     * Memvalidasi kredensial admin dan membuat sesi login baru.
     */
    public function login(Request $request)
    {
        // Validasi format email dan pastikan password terisi
        $data = $request->validate(['email' => 'required|email', 'password' => 'required']);

        // Cocokkan email dan password dengan tabel users
        if (!Auth::attempt($data)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
        }

        // Regenerasi ID sesi untuk mencegah serangan session fixation
        $request->session()->regenerate();
        return redirect('/kelola');
    }

    /**
     * Mengakhiri sesi login admin dan mengamankan ulang token CSRF.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
