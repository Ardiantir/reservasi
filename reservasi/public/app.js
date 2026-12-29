// Data disimpan di localStorage browser (sementara, sebelum memakai database)
const baca = (k, awal) => JSON.parse(localStorage.getItem(k)) ?? awal;
const simpan = (k, v) => localStorage.setItem(k, JSON.stringify(v));
let pilihan = baca('pilihan', [
  {id:1, ikon:'🪟', nama:'Meja Jendela', deskripsi:'Meja untuk berdua dengan pemandangan luar.', kapasitas:2, harga:20000},
  {id:2, ikon:'🌿', nama:'Teras Taman', deskripsi:'Area terbuka yang sejuk di dekat taman.', kapasitas:4, harga:30000},
  {id:3, ikon:'👨‍👩‍👧', nama:'Saung Keluarga', deskripsi:'Saung lesehan untuk makan bersama keluarga.', kapasitas:8, harga:50000}
]);
const $ = s => document.querySelector(s);
const aman = t => String(t).replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');
const rp = n => 'Rp' + Number(n).toLocaleString('id-ID');
const rincian = d => [['Tempat',d.namaTempat],['Tanggal',d.tanggal],['Waktu',d.jam],['Nama',d.nama],['Nomor HP',d.hp],['Email',d.email],['Jumlah orang',d.orang],['Catatan',d.catatan || '-'],['Biaya',rp(d.harga)]]
  .map(([a,b]) => `<dt>${a}</dt><dd>${aman(b)}</dd>`).join('');
const halaman = document.body.dataset.page;
const form = $('#form');

if (halaman === 'index') {
  $('#daftar').innerHTML = pilihan.map(p => `<div class="card"><div class="ikon">${p.ikon}</div><h3>${aman(p.nama)}</h3><p>${aman(p.deskripsi)}</p><p><b>${rp(p.harga)}</b> · maks. ${p.kapasitas} orang</p><a class="btn" href="/reservasi?id=${p.id}">Pesan</a></div>`).join('') || '<p>Belum ada pilihan.</p>';
}
if (halaman === 'kelola') {
  const tampil = () => $('#daftar').innerHTML = pilihan.map(p => `<tr><td>${p.ikon} ${aman(p.nama)}</td><td>${p.kapasitas}</td><td>${rp(p.harga)}</td><td><a class="btn" href="/tambah?id=${p.id}">Edit</a><button class="btn hapus" data-id="${p.id}">Hapus</button></td></tr>`).join('');
  tampil();
  $('#daftar').onclick = e => {
    const id = Number(e.target.dataset.id);
    if (id && confirm('Hapus pilihan ini?')) {
      pilihan = pilihan.filter(p => p.id !== id); simpan('pilihan', pilihan); tampil();
    }
  };
}
const idUrl = Number(new URLSearchParams(location.search).get('id'));
if (halaman === 'tambah') {
  const lama = pilihan.find(p => p.id === idUrl);
  if (lama) {
    $('#judul').textContent = 'Edit pilihan';
    ['nama','deskripsi','kapasitas','harga','ikon'].forEach(k => form.elements[k].value = lama[k]);
  }
  form.onsubmit = e => {
    e.preventDefault();
    const d = Object.fromEntries(new FormData(form));
    d.kapasitas = Number(d.kapasitas); d.harga = Number(d.harga);
    d.id = lama ? lama.id : Date.now();
    pilihan = lama ? pilihan.map(p => p.id === d.id ? d : p) : [...pilihan, d];
    simpan('pilihan', pilihan); location.href = '/kelola';
  };
}
if (halaman === 'reservasi') {
  const f = form.elements;
  f.tempat.innerHTML = '<option value="">Pilih tempat</option>' + pilihan.map(p => `<option value="${p.id}">${aman(p.nama)} (maks. ${p.kapasitas}) - ${rp(p.harga)}</option>`).join('');
  const hari = new Date();
  f.tanggal.min = new Date(hari - hari.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
  const draf = JSON.parse(sessionStorage.getItem('draf'));
  if (draf) Object.entries(draf).forEach(([k,v]) => { if (f[k]) f[k].value = v; });
  if (idUrl) f.tempat.value = idUrl;
  form.onsubmit = e => {
    e.preventDefault();
    const d = Object.fromEntries(new FormData(form));
    const p = pilihan.find(x => x.id === Number(d.tempat));
    if (Number(d.orang) > p.kapasitas) return $('#error').textContent = `Kapasitas ${p.nama} maksimal ${p.kapasitas} orang.`;
    if (baca('reservasi', []).some(r => r.tempat === d.tempat && r.tanggal === d.tanggal && r.jam === d.jam))
      return $('#error').textContent = 'Tempat sudah dipesan pada waktu tersebut. Pilih waktu lain.';
    sessionStorage.setItem('draf', JSON.stringify({...d, namaTempat:p.nama, harga:p.harga}));
    location.href = '/konfirmasi';
  };
}
if (halaman === 'konfirmasi') {
  const d = JSON.parse(sessionStorage.getItem('draf'));
  if (!d) location.href = '/reservasi';
  else {
    $('#rincian').innerHTML = rincian(d);
    $('#ya').onclick = () => {
      const semua = baca('reservasi', []);
      d.kode = 'RSV-' + String(semua.length + 1).padStart(5, '0');
      simpan('reservasi', [...semua, d]); simpan('terakhir', d);
      sessionStorage.removeItem('draf'); location.href = '/tiket';
    };
  }
}
if (halaman === 'tiket') {
  const d = baca('terakhir', null);
  if (!d) location.href = '/reservasi';
  else { $('#kode').textContent = d.kode; $('#rincian').innerHTML = rincian(d); }
}
