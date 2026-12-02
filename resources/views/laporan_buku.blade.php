<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Katalog dan Stok Buku</title>
    <style> body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 30px; color: #333; }
.container { max-width: 960px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
h2 { margin-top: 0; color: #2c3e50; border-bottom: 3px solid #2980b9; padding-bottom: 10px; }
.toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #e9ecef; }
select { padding: 8px 12px; border-radius: 5px; border: 1px solid #ccc; }
.btn { padding: 8px 14px; border-radius: 5px; text-decoration: none; color: white; font-size: 13px; font-weight: bold; border: none; cursor: pointer; display: inline-block; }
.btn-filter { background: #34495e; }
.btn-pdf { background: #e74c3c; }
.btn-preview { background: #e67e22; }
.btn-excel { background: #27ae60; }
.btn-print { background: #3498db; }
table { width: 100%; border-collapse: collapse; margin-top: 10px; }
th, td { padding: 11px 12px; border: 1px solid #ddd; text-align: left; }
th { background: #2c3e50; color: white; }
.text-right { text-align: right; }
.badge { padding: 4px 9px; border-radius: 10px; color: white; font-size: 12px; font-weight: bold; }
.bg-masuk { background: #27ae60; }
.bg-keluar { background: #c0392b; }
.summary-box { margin-top: 20px; padding: 15px; background: #eef6ff; border-left: 5px solid #2980b9; border-radius: 5px; line-height: 1.8; } /* Aturan Khusus Saat Cetak Langsung (Print Browser) */ @media print { .no-print { display: none !important; }
body { background: white; padding: 0; }
.container { box-shadow: none; max-width: 100%; padding: 0; }
} 
        @media print { thead { display: table-header-group; } tr { break-inside: avoid; } }
    </style>
</head>
<body>
    <main class="container">
        <h2>Laporan Katalog dan Stok Buku ({{ $label }})</h2>
        <div class="toolbar no-print">
            <form method="get" action="{{ route('perpus.laporan') }}">
                <label for="filter">Filter Buku</label>
                <select id="filter" name="filter">
                    <option value="" @selected($filter === '')>Semua Buku</option>
                    <option value="tersedia" @selected($filter === 'tersedia')>Buku Tersedia</option>
                    <option value="habis" @selected($filter === 'habis')>Buku Habis</option>
                </select>
                <label for="q">Cari Buku</label>
                <input id="q" name="q" type="search" value="{{ $keyword }}" maxlength="100">
                <label for="sort">Urutkan</label>
                <select id="sort" name="sort">
                    <option value="id" @selected($sort === 'id')>ID</option>
                    <option value="judul_buku" @selected($sort === 'judul_buku')>Judul</option>
                    <option value="stok" @selected($sort === 'stok')>Stok</option>
                </select>
                <button class="btn btn-filter">Terapkan Filter</button>
            </form>
            <div>
                <a class="btn btn-preview" target="_blank" rel="noopener" href="{{ route('perpus.laporan.pdf', ['filter' => $filter, 'q' => $keyword, 'sort' => $sort, 'mode' => 'stream']) }}">Preview PDF</a>
                <a class="btn btn-pdf" href="{{ route('perpus.laporan.pdf', ['filter' => $filter, 'q' => $keyword, 'sort' => $sort]) }}">Download PDF</a>
                <a class="btn btn-excel" href="{{ route('perpus.laporan.excel', ['filter' => $filter, 'q' => $keyword, 'sort' => $sort]) }}">Export Excel (CSV)</a>
                <button class="btn btn-print" type="button" onclick="window.print()">Cetak Langsung</button>
            </div>
        </div>
        @include('partials.laporan_buku_data')
    </main>
</body>
</html>
