@extends('layouts.admin', ['halaman' => 'daftar-reservasi', 'judul' => 'Daftar Reservasi'])

@section('isi')
<div class="bar">
    <h2>Daftar Reservasi</h2>
    <a class="btn outline" href="/kelola">Kelola Tempat</a>
</div>
<div class="card scroll">
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Pemesan</th>
                <th>Tempat</th>
                <th>Jadwal</th>
                <th>Orang</th>
                <th>Total</th>
                <th>Pembayaran</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reservasis as $r)
                @php
                    $statusBayar = $r->pembayaran->status ?? 'belum bayar';
                    $metodeBayar = $r->pembayaran->metode ?? '-';
                    $kelasBayar = $statusBayar === 'lunas' ? 'badge-lunas' : 'badge-belum';
                @endphp
                <tr>
                    <td><strong>{{ $r->kode }}</strong></td>
                    <td>
                        {{ $r->nama }}
                        <span class="sub">{{ $r->hp }}</span>
                    </td>
                    <td>{{ $r->tempat->nama ?? '-' }}</td>
                    <td>
                        {{ $r->tanggal }}
                        <span class="sub">{{ $r->jam }}</span>
                    </td>
                    <td>{{ $r->orang }}</td>
                    <td>Rp{{ number_format($r->total, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge {{ $kelasBayar }}">{{ $statusBayar }}</span>
                        <span class="sub" style="text-transform: capitalize;">{{ $metodeBayar }}</span>
                    </td>
                    <td>
                        <span class="badge badge-{{ $r->status }}">{{ $r->status }}</span>
                    </td>
                    <td>
                        <div class="aksi-cell">
                            @if ($r->status !== 'confirmed')
                                <form method="POST" action="/admin/reservasi/{{ $r->id }}/konfirmasi">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn">Konfirmasi</button>
                                </form>
                            @endif
                            @if ($statusBayar !== 'lunas' && $r->status !== 'cancelled')
                                <form method="POST" action="/admin/reservasi/{{ $r->id }}/lunas">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn gold">Tandai Lunas</button>
                                </form>
                            @endif
                            @if ($r->status !== 'cancelled')
                                <form method="POST" action="/admin/reservasi/{{ $r->id }}/batal" class="form-konfirmasi" data-judul="Batalkan Reservasi?" data-pesan="Yakin ingin membatalkan reservasi {{ $r->kode }} atas nama {{ $r->nama }}? Jadwalnya akan bisa dipesan kembali." data-tombol="Ya, Batalkan">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn hapus">Batalkan</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="tengah">Belum ada reservasi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

