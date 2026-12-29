@extends('layouts.admin', ['halaman' => 'kelola', 'judul' => 'Kelola pilihan'])

@section('isi')
<div class="bar">
    <h2>Kelola Pilihan Reservasi</h2>
    <a class="btn" href="/tambah">+ Tambah Tempat</a>
</div>
<div class="card scroll">
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Kapasitas</th>
                <th>Biaya</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="daftar">
            @forelse ($tempats as $p)
                <tr>
                    <td><strong>{{ $p->ikon ?: '🍽️' }} {{ $p->nama }}</strong></td>
                    <td><span class="sub">{{ $p->deskripsi }}</span></td>
                    <td>{{ $p->kapasitas }} orang</td>
                    <td>Rp{{ number_format($p->harga, 0, ',', '.') }}</td>
                    <td>
                        <div class="aksi-cell">
                            <a class="btn" href="/tempat/{{ $p->id }}/edit">Edit</a>
                            <form method="POST" action="/tempat/{{ $p->id }}" class="form-konfirmasi" data-judul="Hapus Tempat?" data-pesan="Yakin ingin menghapus &quot;{{ $p->nama }}&quot;? Tindakan ini tidak bisa dibatalkan." data-tombol="Ya, Hapus">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn hapus">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="tengah">Belum ada pilihan tempat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

