@extends('layouts.admin', ['halaman' => 'tambah', 'judul' => $tempat->exists ? 'Edit pilihan' : 'Tambah pilihan'])

@section('isi')
<div class="form-wrap">
    <h2 id="judul">{{ $tempat->exists ? 'Edit Pilihan Tempat' : 'Tambah Pilihan Tempat' }}</h2>
    <form id="form" method="POST" action="{{ $tempat->exists ? '/tempat/' . $tempat->id : '/tempat' }}" class="card">
        @csrf
        @if ($tempat->exists)
            @method('PUT')
        @endif
        <label>Nama tempat
            <input name="nama" value="{{ old('nama', $tempat->nama) }}" required maxlength="40">
        </label>
        <label>Deskripsi
            <textarea name="deskripsi" required maxlength="120">{{ old('deskripsi', $tempat->deskripsi) }}</textarea>
        </label>
        <div class="dua">
            <label>Kapasitas (orang)
                <input type="number" name="kapasitas" value="{{ old('kapasitas', $tempat->kapasitas) }}" min="1" max="50" required>
            </label>
            <label>Biaya reservasi (Rp)
                <input type="number" name="harga" value="{{ old('harga', $tempat->harga) }}" min="0" step="1000" required>
            </label>
        </div>
        <label>Ikon
            @php $ikonAktif = old('ikon', $tempat->ikon ?: '🍽️'); @endphp
            <select name="ikon">
                @foreach (['🪟', '🌿', '👨‍👩‍👧', '⭐', '🍽️'] as $ikon)
                    <option value="{{ $ikon }}" {{ $ikonAktif === $ikon ? 'selected' : '' }}>{{ $ikon }}</option>
                @endforeach
            </select>
        </label>
        @if ($errors->any())
            <p class="error">{{ $errors->first() }}</p>
        @endif
        <div class="aksi">
            <a class="btn outline" href="/kelola">Batal</a>
            <button type="submit" class="btn">Simpan</button>
        </div>
    </form>
</div>
@endsection

