{{-- Partial rincian reservasi: dipakai bersama oleh halaman konfirmasi dan tiket --}}
@php
    // Default status pembayaran "belum bayar" jika belum dikirim dari controller
    $statusBayarRincian = $statusBayar ?? 'belum bayar';
    // Tentukan warna badge berdasarkan status pembayaran
    $kelasBayarRincian = $statusBayarRincian === 'lunas' ? 'badge-lunas' : 'badge-belum';
@endphp
<dl id="rincian">
    <dt>Tempat</dt><dd>{{ $tempat->nama }}</dd>
    <dt>Tanggal</dt><dd>{{ $r->tanggal }}</dd>
    <dt>Waktu</dt><dd>{{ $r->jam }}</dd>
    <dt>Nama</dt><dd>{{ $r->nama }}</dd>
    <dt>Nomor HP</dt><dd>{{ $r->hp }}</dd>
    <dt>Email</dt><dd>{{ $r->email }}</dd>
    <dt>Jumlah orang</dt><dd>{{ $r->orang }} orang</dd>
    <dt>Catatan</dt><dd>{{ $r->catatan ?: '-' }}</dd>
    <dt>Biaya reservasi</dt><dd>Rp{{ number_format($r->total, 0, ',', '.') }}</dd>
    {{-- Status reservasi hanya ditampilkan di halaman tiket (bukan di halaman konfirmasi) --}}
    @if (!empty($tampilkanStatusReservasi))
        <dt>Status reservasi</dt><dd><span class="badge badge-{{ $r->status }}">{{ $r->status }}</span></dd>
    @endif
    <dt>Metode pembayaran</dt><dd style="text-transform: capitalize;">{{ $metode }}</dd>
    <dt>Status pembayaran</dt><dd><span class="badge {{ $kelasBayarRincian }}">{{ $statusBayarRincian }}</span></dd>
</dl>
