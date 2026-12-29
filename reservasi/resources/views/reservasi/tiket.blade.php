@extends('layouts.app', ['halaman' => 'tiket', 'judul' => 'Reservasi berhasil'])

@section('isi')
@php
    $metode = $pembayaran->metode ?? 'bayar di tempat';
    $statusBayar = $pembayaran->status ?? 'belum bayar';
@endphp

<div class="sukses">✓</div>
<h2 class="tengah">Reservasi Berhasil</h2>
<div class="card tiket">
    <h3 id="kode">{{ $r->kode }}</h3>
    @include('partials.rincian', [
        'r' => $r,
        'tempat' => $tempat,
        'metode' => $metode,
        'statusBayar' => $statusBayar,
        'tampilkanStatusReservasi' => true,
    ])

    <div class="bayar-box">
        @if ($statusBayar === 'lunas')
            <h4>Pembayaran Lunas (Simulasi)</h4>
            <p>Terima kasih! Pembayaran kamu sudah ditandai <strong>lunas</strong> oleh admin.</p>
        @elseif ($metode === 'transfer')
            <h4>Instruksi Transfer Bank (Simulasi)</h4>
            <p>Transfer sejumlah <strong>Rp{{ number_format($r->total, 0, ',', '.') }}</strong> ke rekening contoh:</p>
            <div class="rekening-demo">BCA 1234-5678-90 · a.n. Saung Rasa Resto</div>
            <p class="catatan-simulasi">Ini hanya simulasi. Admin dapat menandai status menjadi <strong>lunas</strong> dari halaman Daftar Reservasi.</p>
        @elseif ($metode === 'qris')
            <h4>QRIS DEMO (Simulasi)</h4>
            <img class="qris-img" src="{{ asset('images/qris-demo.svg') }}" alt="QRIS DEMO Simulasi">
            <p class="catatan-simulasi tengah">Gambar QRIS ini bertuliskan DEMO (simulasi, bukan transaksi nyata).</p>
        @else
            <h4>Bayar di Tempat</h4>
            <p>Tunjukkan tiket ini saat datang dan lakukan pembayaran di kasir.</p>
        @endif
    </div>

    <p class="tengah catatan-simulasi" style="margin-top: 14px;">Simpan atau cetak tiket ini untuk ditunjukkan saat datang ke Saung Rasa.</p>
</div>
<div class="aksi" style="max-width: 640px; margin: 18px auto 0;">
    <button type="button" class="btn outline" onclick="print()">Cetak tiket</button>
    <a class="btn" href="/">Ke beranda</a>
</div>
@endsection

