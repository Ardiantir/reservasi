@extends('layouts.app', ['halaman' => 'index', 'judul' => 'Beranda'])

@section('isi')
    @include('landing.hero')
    @include('landing.langkah')
    @include('landing.tempat')
    @include('landing.menu')
    @include('landing.info')
@endsection

