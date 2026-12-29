@php
    $menuUnggulan = [
        [
            'nama' => 'Nasi Liwet Komplit',
            'gambar' => 'nasi-liwet.jpg',
            'deskripsi' => 'Nasi gurih daun salam dengan ayam goreng, tahu tempe, lalapan, dan sambal terasi.',
            'harga' => 45000,
        ],
        [
            'nama' => 'Gurame Bakar Kecap',
            'gambar' => 'gurame-bakar.jpg',
            'deskripsi' => 'Ikan gurame segar bakar arang bumbu kecap manis, cocok untuk makan bersama.',
            'harga' => 95000,
        ],
        [
            'nama' => 'Ayam Bakar Madu',
            'gambar' => 'ayam-bakar.jpg',
            'deskripsi' => 'Ayam kampung empuk dengan olesan madu dan rempah pilihan, disajikan hangat.',
            'harga' => 38000,
        ],
        [
            'nama' => 'Es Jeruk Nipis',
            'gambar' => 'es-jeruk.jpg',
            'deskripsi' => 'Minuman perasan jeruk nipis segar dengan daun mint untuk melepas dahaga.',
            'harga' => 15000,
        ],
    ];
@endphp

<section class="section" id="menu-unggulan">
    <div class="section-head">
        <h2>Menu Unggulan</h2>
        <p>Beberapa hidangan favorit pelanggan kami.</p>
    </div>
    <div class="grid-4">
        @foreach ($menuUnggulan as $m)
            <div class="card card-menu">
                <img class="foto-box" src="{{ asset('images/' . $m['gambar']) }}" alt="{{ $m['nama'] }}">
                <div class="card-body">
                    <h3>{{ $m['nama'] }}</h3>
                    <p>{{ $m['deskripsi'] }}</p>
                    <div class="card-meta">
                        <span class="harga">Rp{{ number_format($m['harga'], 0, ',', '.') }}</span>
                        <span>Favorit</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
