@php
    $cariFotoTempat = function ($slug) {
        foreach (['.jpg', '.jpeg', '.png', '.webp'] as $ext) {
            if (file_exists(public_path('images/' . $slug . $ext))) {
                return asset('images/' . $slug . $ext);
            }
        }
        return null;
    };
@endphp

<section class="section" id="pilihan-tempat">
    <div class="section-head">
        <h2>Pilihan Tempat</h2>
        <p>Beragam area nyaman untuk makan berdua hingga acara keluarga.</p>
    </div>
    <div id="daftar" class="grid">
        @forelse ($tempats as $p)
            @php $fotoTempat = $cariFotoTempat(\Illuminate\Support\Str::slug($p->nama)); @endphp
            <div class="card card-tempat">
                @if ($fotoTempat)
                    <img class="foto-box" src="{{ $fotoTempat }}" alt="{{ $p->nama }}">
                @else
                    <div class="foto-placeholder">
                        {{ $p->ikon ?: '🍽️' }}
                        <span>{{ $p->nama }}</span>
                    </div>
                @endif
                <div class="card-body">
                    <h3>{{ $p->nama }}</h3>
                    <p>{{ $p->deskripsi }}</p>
                    <div class="card-meta">
                        <span class="harga">Rp{{ number_format($p->harga, 0, ',', '.') }}</span>
                        <span>Maks. {{ $p->kapasitas }} orang</span>
                    </div>
                    <a class="btn full" href="/reservasi?id={{ $p->id }}">Pesan Sekarang</a>
                </div>
            </div>
        @empty
            <p class="card">Belum ada pilihan tempat.</p>
        @endforelse
    </div>
</section>

