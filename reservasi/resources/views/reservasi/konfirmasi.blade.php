@extends('layouts.app', ['halaman' => 'konfirmasi', 'judul' => 'Konfirmasi'])

@section('isi')
<div class="form-wrap">
    <h2>Konfirmasi Pemesanan</h2>
    <div class="card">
        @include('partials.rincian', [
            'r' => $r,
            'tempat' => $tempat,
            'metode' => $metode,
            'statusBayar' => 'belum bayar',
            'tampilkanStatusReservasi' => false,
        ])

        <div class="bayar-box">
            @if ($metode === 'transfer')
                <h4>Instruksi Transfer Bank (Simulasi)</h4>
                <p>Silakan lakukan simulasi transfer ke rekening contoh berikut:</p>
                <div class="rekening-demo">BCA 1234-5678-90 · a.n. Saung Rasa Resto</div>
                <p class="catatan-simulasi">Tidak ada uang asli yang ditransfer. Admin akan menandai lunas setelah simulasi dicek.</p>
            @elseif ($metode === 'qris')
                <h4>QRIS DEMO (Simulasi)</h4>
                <p class="tengah">Contoh tampilan QRIS untuk keperluan simulasi:</p>
                <img class="qris-img" src="{{ asset('images/qris-demo.svg') }}" alt="QRIS DEMO Simulasi">
                <p class="catatan-simulasi tengah">QRIS ini hanya contoh (DEMO), jangan discan untuk pembayaran asli.</p>
            @else
                <h4>Bayar di Tempat</h4>
                <p>Pembayaran dilakukan langsung di kasir Saung Rasa saat kamu tiba sesuai jadwal reservasi.</p>
            @endif
        </div>

        <div class="aksi">
            <a class="btn outline" href="/reservasi">Ubah data</a>
            <form method="POST" action="/reservasi">
                @csrf
                <button type="submit" class="btn" id="ya">Konfirmasi &amp; Buat Tiket</button>
            </form>
        </div>
    </div>
</div>
@endsection

