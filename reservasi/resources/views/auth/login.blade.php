@extends('layouts.app', ['halaman' => 'login', 'judul' => 'Login Admin'])

@section('isi')
<div class="login-wrap">
    <h2 class="tengah">Login Admin</h2>
    <p class="tengah sub" style="margin-bottom: 18px;">Masuk untuk mengelola pilihan tempat dan status reservasi.</p>
    <form method="POST" action="/login" class="card">
        @csrf
        <label>Email
            <input type="email" name="email" value="{{ old('email') }}" placeholder="adminsaungrasa@gmail.com" required autofocus>
        </label>
        <label>Password
            <input type="password" name="password" placeholder="Masukkan password" required>
        </label>
        @if ($errors->any())
            <p class="error">{{ $errors->first() }}</p>
        @endif
        <button type="submit" class="btn full">Login</button>
    </form>
</div>
@endsection

