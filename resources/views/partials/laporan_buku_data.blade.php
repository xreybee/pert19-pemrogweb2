<table class="data-table">
    <thead><tr><th>No</th><th>Kode Buku</th><th>Judul Buku</th><th>Penulis</th><th>Stok</th><th>Status</th></tr></thead>
    <tbody>
        @forelse ($buku as $item)
            <tr><td>{{ $loop->iteration }}</td><td>{{ $item->kode_buku }}</td><td>{{ $item->judul_buku }}</td>
                <td>{{ $item->penulis }}</td><td>{{ $item->stok }}</td><td>{{ $item->stok > 0 ? 'Tersedia' : 'Habis' }}</td></tr>
        @empty
            <tr><td colspan="6">Tidak ada buku untuk filter ini.</td></tr>
        @endforelse
    </tbody>
</table>
<div class="summary-box">
    @foreach ($rekap as $judul => $jumlah)
        <div><strong>{{ $judul }}:</strong> {{ $jumlah }}</div>
    @endforeach
</div>
