<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Katalog dan Stok Buku</title>
    <style> body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #222; }
.kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
.kop-surat h2 { margin: 0; font-size: 18px; text-transform: uppercase; }
.kop-surat h4 { margin: 4px 0; font-size: 13px; font-weight: normal; }
.kop-surat p { margin: 2px 0; font-size: 10px; color: #555; }
.meta-info { width: 100%; margin-bottom: 15px; }
.meta-info td { padding: 3px 0; border: none; }
.data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
.data-table th, .data-table td { border: 1px solid #333; padding: 8px; text-align: left; }
.data-table th { background-color: #2c3e50; color: #ffffff; text-align: center; }
.text-center { text-align: center; }
.text-right { text-align: right; }
.total-row { background-color: #f2f2f2; font-weight: bold; }
.ttd-table { width: 100%; margin-top: 40px; }
.ttd-table td { border: none; text-align: center; width: 50%; vertical-align: top; }
.ruang-ttd { height: 65px; } 
        .summary-box { margin-top: 15px; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
    </style>
</head>
<body>
    <div class="kop-surat"><h2>E-Perpustakaan Kampus</h2><h4>Laporan Katalog dan Stok Buku</h4></div>
    <p>Filter: {{ $label }} | Tanggal Cetak: {{ $tanggal }}</p>
    @include('partials.laporan_buku_data')
    <table class="ttd-table">
        <tr>
            <td>Kepala Perpustakaan<div class="ruang-ttd"></div>( ........................................ )</td>
            <td>Petugas Perpustakaan<div class="ruang-ttd"></div>( ........................................ )</td>
        </tr>
    </table>
</body>
</html>
