@php
    $heroFoto = null;
    foreach (['hero.jpg', 'hero.jpeg', 'hero.png', 'hero.webp'] as $kandidat) {
        if (file_exists(public_path('images/' . $kandidat))) {
            $heroFoto = asset('images/' . $kandidat);
            break;
        }
    }
@endphp

<header class="hero" @if ($heroFoto) style="background-image: linear-gradient(135deg, rgba(16, 42, 31, 0.78), rgba(31, 77, 58, 0.62)), url('{{ $heroFoto }}');" @endif>
    <div class="hero-inner">
        <span class="hero-badge">Restoran Keluarga · Masakan Nusantara</span>
        <h1>Pesan meja favoritmu di Saung Rasa</h1>
        <p>Nikmati hidangan hangat bersama orang tersayang. Pilih area makan, tentukan waktu, dan datang tanpa antre.</p>
        <div class="hero-aksi">
            <a class="btn gold" href="/reservasi">Reservasi sekarang</a>
            <a class="btn outline-putih" href="#pilihan-tempat">Lihat pilihan tempat</a>
        </div>
    </div>
</header>

