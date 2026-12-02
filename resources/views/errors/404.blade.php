@extends('layout')

@section('title', '404 · E-Perpustakaan Kampus')

@section('content')
<main class="card">
    <div class="header-row"><h2>404 · Buku atau Halaman Tidak Ditemukan</h2></div>
    <p>Buku yang diminta mungkin sudah dihapus, atau alamat yang dimasukkan tidak tersedia.</p>
    <a href="{{ route('perpus.catalog') }}">Kembali ke katalog buku</a>
</main>
@endsection
