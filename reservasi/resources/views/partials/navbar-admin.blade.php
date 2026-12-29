<nav>
    <a class="logo" href="/">🍃 Saung Rasa</a>
    <div class="nav-links">
        <a href="/">Beranda</a>
        <a href="/admin/reservasi" class="{{ request()->is('admin/reservasi*') ? 'aktif' : '' }}">Daftar Reservasi</a>
        <a href="/kelola" class="{{ request()->is('kelola', 'tambah', 'tempat*') ? 'aktif' : '' }}">Kelola</a>
        <form method="POST" action="/logout">
            @csrf
            <button type="submit" class="btn gold">Logout</button>
        </form>
    </div>
</nav>

