@extends('layout')

@section('title', $buku->judul_buku)

@section('content')
<main class="card">
    <div class="header-row"><h2>{{ $buku->judul_buku }}</h2></div>
    <dl>
        <dt>Kode buku</dt><dd>{{ $buku->kode_buku }}</dd>
        <dt>Penulis</dt><dd>{{ $buku->penulis }}</dd>
        <dt>Stok</dt><dd>{{ $buku->stok }}</dd>
    </dl>
    <a href="{{ route('perpus.catalog') }}">Kembali ke katalog buku</a>
</main>
@endsection
