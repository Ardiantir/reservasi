{{-- Modal konfirmasi custom untuk tindakan hapus/batalkan di halaman admin --}}
<div id="modal-konfirmasi" class="modal-backdrop" hidden role="dialog" aria-modal="true" aria-labelledby="modal-judul">
    <div class="modal-box">
        {{-- Ikon tempat sampah SVG --}}
        <div class="modal-ikon" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="3 6 5 6 21 6"></polyline>
                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                <path d="M10 11v6"></path>
                <path d="M14 11v6"></path>
                <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path>
            </svg>
        </div>
        <h3 id="modal-judul">Konfirmasi</h3>
        <p id="modal-pesan">Apakah kamu yakin ingin melanjutkan tindakan ini?</p>
        <div class="modal-aksi">
            <button type="button" class="btn outline" id="modal-batal">Batal</button>
            <button type="button" class="btn hapus" id="modal-ya">Ya, Hapus</button>
        </div>
    </div>
</div>

<script>
(function () {
    // Ambil elemen modal dan tombol yang akan dikontrol
    const modal = document.getElementById('modal-konfirmasi');
    const judulEl = document.getElementById('modal-judul');
    const pesanEl = document.getElementById('modal-pesan');
    const btnBatal = document.getElementById('modal-batal');
    const btnYa = document.getElementById('modal-ya');
    // Menyimpan referensi form yang sedang menunggu konfirmasi
    let formAktif = null;

    // Menyembunyikan modal dan mereset referensi form aktif
    function tutupModal() {
        modal.hidden = true;
        formAktif = null;
    }

    // Tangkap event submit dari semua form ber-class "form-konfirmasi"
    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (!form.classList.contains('form-konfirmasi')) return;

        // Tahan pengiriman form agar pengguna mengonfirmasi terlebih dahulu
        e.preventDefault();
        formAktif = form;

        // Isi teks modal dari atribut data-* pada form yang diklik
        judulEl.textContent = form.dataset.judul || 'Konfirmasi';
        pesanEl.textContent = form.dataset.pesan || 'Apakah kamu yakin?';
        btnYa.textContent = form.dataset.tombol || 'Ya, Lanjutkan';

        modal.hidden = false;
        btnBatal.focus();
    });

    // Kirim form hanya jika pengguna menekan tombol konfirmasi ("Ya, ...")
    btnYa.addEventListener('click', function () {
        if (!formAktif) return;
        const f = formAktif;
        tutupModal();
        f.submit();
    });

    // Tutup modal saat klik Batal
    btnBatal.addEventListener('click', tutupModal);

    // Tutup modal saat klik area gelap di luar kotak dialog
    modal.addEventListener('click', function (e) {
        if (e.target === modal) tutupModal();
    });

    // Tutup modal saat menekan tombol Escape di keyboard
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.hidden) tutupModal();
    });
})();
</script>
