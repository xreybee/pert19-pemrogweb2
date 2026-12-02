<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanBukuController extends Controller
{
    private function report(Request $request): array
    {
        $filter = $request->query('filter');
        $label = match ($filter) {
            'tersedia' => 'Buku Tersedia',
            'habis' => 'Buku Habis',
            default => 'Semua Buku',
        };
        $input = $request->validate(['q' => 'nullable|string|max:100']);
        $keyword = $input['q'] ?? '';
        $sort = $request->query('sort');
        $sort = in_array($sort, ['id', 'judul_buku', 'stok'], true) ? $sort : 'id';
        $query = Buku::query()->orderBy($sort);
        if ($keyword !== '') {
            $pattern = '%'.$keyword.'%';
            $query->where(function ($subQuery) use ($pattern) {
                $subQuery->where('judul_buku', 'like', $pattern)->orWhere('kode_buku', 'like', $pattern);
            });
        }
        if ($filter === 'tersedia') {
            $query->where('stok', '>', 0);
        } elseif ($filter === 'habis') {
            $query->where('stok', 0);
        } else {
            $filter = '';
        }
        $buku = $query->get();
        $tersedia = $buku->where('stok', '>', 0)->count();

        return [
            'buku' => $buku,
            'filter' => $filter,
            'keyword' => $keyword,
            'sort' => $sort,
            'label' => $label,
            'tanggal' => now()->format('d/m/Y'),
            'rekap' => [
                'Jumlah judul buku' => $buku->count(),
                'Total stok buku' => $buku->sum('stok'),
                'Judul tersedia' => $tersedia,
                'Judul habis' => $buku->count() - $tersedia,
            ],
        ];
    }

    public function index(Request $request)
    {
        return view('laporan_buku', $this->report($request));
    }

    public function exportPdf(Request $request)
    {
        $pdf = Pdf::loadView('laporan_buku_pdf', $this->report($request))->setPaper('a4', 'portrait');

        return $request->query('mode') === 'stream' ? $pdf->stream('Laporan-Stok-Buku.pdf') : $pdf->download('Laporan-Stok-Buku.pdf');
    }

    public function exportExcel(Request $request)
    {
        $report = $this->report($request);

        return response()->streamDownload(function () use ($report) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['No', 'Kode Buku', 'Judul Buku', 'Penulis', 'Stok', 'Status'], ';', '"', '');
            foreach ($report['buku'] as $i => $item) {
                fputcsv($handle, [
                    $i + 1,
                    $this->csvText($item->kode_buku),
                    $this->csvText($item->judul_buku),
                    $this->csvText($item->penulis),
                    $item->stok,
                    $item->stok > 0 ? 'Tersedia' : 'Habis',
                ], ';', '"', '');
            }
            fputcsv($handle, [], ';', '"', '');
            foreach ($report['rekap'] as $label => $value) {
                fputcsv($handle, [$label, $value], ';', '"', '');
            }
            fclose($handle);
        }, 'Laporan-Stok-Buku.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function csvText(string $value): string
    {
        return preg_match('/^(?:[\t\r\n]|[\p{Z}\s]*[=+\-@＝＋－＠])/u', $value) ? "'".$value : $value;
    }
}
