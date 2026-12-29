@extends('layouts.app', ['halaman' => 'reservasi', 'judul' => 'Reservasi'])

@section('isi')
<div class="form-wrap">
    <h2>Form Reservasi Meja</h2>
    <form id="form" method="POST" action="/konfirmasi" class="card">
        @csrf
        <label>Pilihan tempat
            <select name="tempat_id" required>
                <option value="">Pilih tempat</option>
                @foreach ($tempats as $p)
                    <option value="{{ $p->id }}" {{ old('tempat_id', $pilihanId) == $p->id ? 'selected' : '' }}>
                        {{ $p->nama }} (maks. {{ $p->kapasitas }} orang) - Rp{{ number_format($p->harga, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>
        </label>
        <div class="dua">
            <label>Tanggal
                <input type="date" name="tanggal" value="{{ old('tanggal') }}" min="{{ date('Y-m-d') }}" required>
            </label>
            <label>Waktu
                <select name="jam" required>
                    <option value="">Pilih waktu</option>
                    @foreach (['11:00', '13:00', '17:00', '19:00', '21:00'] as $jam)
                        <option value="{{ $jam }}" {{ old('jam') === $jam ? 'selected' : '' }}>{{ $jam }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <label>Nama pemesan
            <input name="nama" value="{{ old('nama') }}" maxlength="60" placeholder="Contoh: Budi Santoso" required>
        </label>
        <div class="dua">
            <label>Nomor HP
                <input type="tel" name="hp" value="{{ old('hp') }}" pattern="[0-9]{10,13}" title="10 sampai 13 angka" placeholder="081234567890" required>
            </label>
            <label>Email
                <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
            </label>
        </div>
        <label>Jumlah orang
            <input type="number" name="orang" value="{{ old('orang') }}" min="1" placeholder="Contoh: 2" required>
        </label>
        <label>Catatan (opsional)
            <textarea name="catatan" maxlength="200" placeholder="Contoh: butuh kursi bayi atau dekat taman">{{ old('catatan') }}</textarea>
        </label>

        @php $metodeAktif = old('metode', 'bayar di tempat'); @endphp
        <div style="margin-bottom: 16px;">
            <strong style="display:block; font-size:0.95rem;">Metode pembayaran (simulasi)</strong>
            <div class="metode-grid">
                <label class="metode-item">
                    <input type="radio" name="metode" value="transfer" {{ $metodeAktif === 'transfer' ? 'checked' : '' }} required>
                    <span>
                        <strong>Transfer Bank</strong>
                        <small>Rekening contoh BCA/BRI</small>
                    </span>
                </label>
                <label class="metode-item">
                    <input type="radio" name="metode" value="qris" {{ $metodeAktif === 'qris' ? 'checked' : '' }}>
                    <span>
                        <strong>QRIS (DEMO)</strong>
                        <small>Gambar kode QR simulasi</small>
                    </span>
                </label>
                <label class="metode-item">
                    <input type="radio" name="metode" value="bayar di tempat" {{ $metodeAktif === 'bayar di tempat' ? 'checked' : '' }}>
                    <span>
                        <strong>Bayar di Tempat</strong>
                        <small>Bayar tunai di kasir</small>
                    </span>
                </label>
            </div>
            <p class="catatan-simulasi">Pembayaran bersifat simulasi (tanpa payment gateway). Status awal adalah <strong>belum bayar</strong> sampai ditandai lunas oleh admin.</p>
        </div>

        @if ($errors->any())
            <p id="error" class="error">{{ $errors->first() }}</p>
        @endif
        <button type="submit" class="btn full">Lanjut ke konfirmasi</button>
    </form>
</div>
@endsection

