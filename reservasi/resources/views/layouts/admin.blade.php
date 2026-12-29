{{-- Layout utama seluruh halaman area admin --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judul }} · Admin Saung Rasa</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body data-page="{{ $halaman }}">
{{-- Navbar khusus admin (Beranda, Daftar Reservasi, Kelola, Logout) --}}
@include('partials.navbar-admin')
<main>
    {{-- Tampilkan pesan notifikasi flash dari aksi admin (simpan, ubah, hapus, konfirmasi, dll.) --}}
    @if (session('pesan'))
        <p class="pesan">{{ session('pesan') }}</p>
    @endif
    {{-- Tempat konten utama tiap halaman admin --}}
    @yield('isi')
</main>
@include('partials.footer')
{{-- Modal konfirmasi custom untuk tombol Hapus dan Batalkan --}}
@include('partials.modal-konfirmasi')
</body>
</html>
