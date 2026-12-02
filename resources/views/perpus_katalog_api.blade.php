@extends('layout')

@section('title', 'Katalog Buku E-Perpustakaan')
@section('content')
<main class="card">
    <p><a href="{{ route('perpus.laporan') }}">Laporan Katalog dan Stok Buku</a></p>
    <div class="header-row">
        <h2>Katalog Buku E-Perpustakaan</h2>
        <span class="badge-status" id="indikatorApi" role="status">API STATUS: Memuat...</span>
    </div>
    <div class="stats"><div class="stat"><strong data-stat="0">0</strong>Total judul</div><div class="stat"><strong data-stat="1">0</strong>Total stok</div><div class="stat"><strong data-stat="2">0</strong>Judul tersedia</div><div class="stat"><strong data-stat="3">0</strong>Stok habis</div></div>
    <p id="feedback" class="alert" role="status" aria-live="polite" hidden></p>
    <form id="api-form" class="form-row" data-endpoint="/api/buku" data-book="true" data-label="buku">
        <input name="kode_buku" aria-label="Kode buku" placeholder="Kode Buku" required maxlength="255">
        <input name="judul_buku" aria-label="Judul buku" placeholder="Judul Buku" required maxlength="255">
        <input name="penulis" aria-label="Penulis" placeholder="Penulis" required maxlength="255">
        <input name="stok" aria-label="Stok" placeholder="Stok" required type="number" min="0" step="1" max="4294967295">
        <button type="submit" class="btn-simpan">+ Simpan ke API</button>
        <button type="button" id="cancel-edit" hidden>Batal edit</button>
    </form>
    <label class="catalog-search">Cari buku <input type="search" id="catalog-search" placeholder="Kode, judul, atau penulis"></label>
    <div class="table-scroll">
        <table>
            <thead><tr><th>Kode Buku</th><th>Judul Buku</th><th>Penulis</th><th>Stok</th><th>Ketersediaan</th><th>Aksi API</th></tr></thead>
            <tbody id="api-rows">
                <tr><td colspan="6">Memuat data dari endpoint /api/buku...</td></tr>
            </tbody>
        </table>
    </div>
</main>
<dialog id="detail" aria-labelledby="detail-title">
    <h2 id="detail-title">Detail Buku</h2>
    <dl></dl>
    <p><a id="detail-page" href="{{ route('perpus.catalog') }}">Buka halaman detail buku</a></p>
    <form method="dialog"><button>Tutup</button></form>
</dialog>
<script defer src="{{ asset('academic-api.js') }}"></script>
@endsection
