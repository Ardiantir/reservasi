{{-- Layout utama halaman pelanggan dan login --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judul }} · Saung Rasa</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body data-page="{{ $halaman }}">
{{-- Navbar pelanggan (otomatis menampilkan menu admin jika sedang login) --}}
@include('partials.navbar')
<main>
    {{-- Tampilkan pesan notifikasi flash dari session jika ada --}}
    @if (session('pesan'))
        <p class="pesan">{{ session('pesan') }}</p>
    @endif
    {{-- Tempat konten utama tiap halaman --}}
    @yield('isi')
</main>
@include('partials.footer')
</body>
</html>
