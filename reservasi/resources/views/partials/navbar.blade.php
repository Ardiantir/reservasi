<nav>
    <a class="logo" href="/">🍃 Saung Rasa</a>
    <div class="nav-links">
        <a href="/" class="{{ request()->is('/') ? 'aktif' : '' }}">Beranda</a>
        @auth
            <a href="/admin/reservasi" class="{{ request()->is('admin/reservasi*') ? 'aktif' : '' }}">Daftar Reservasi</a>
            <a href="/kelola" class="{{ request()->is('kelola', 'tambah', 'tempat*') ? 'aktif' : '' }}">Kelola</a>
            <form method="POST" action="/logout">
                @csrf
                <button type="submit" class="btn gold">Logout</button>
            </form>
        @else
            <a href="/login" class="{{ request()->is('login') ? 'aktif' : '' }}">Login Admin</a>
            <a class="btn" href="/reservasi">Reservasi</a>
        @endauth
    </div>
</nav>

