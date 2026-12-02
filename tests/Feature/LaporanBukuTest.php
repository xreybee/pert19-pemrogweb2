<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanBukuTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $connection = $this->app['db']->connection();
        if ($connection->getDriverName() !== 'sqlite' || $connection->getDatabaseName() !== ':memory:') {
            throw new \RuntimeException('Database uji harus SQLite dalam memori.');
        }
    }

    public function test_akses_laporan_dan_ekspor_dibatasi(): void
    {
        $this->get('/perpus/laporan')->assertUnauthorized();
        $this->get('/perpus/laporan/pdf')->assertUnauthorized();
        $this->get('/perpus/laporan/excel')->assertUnauthorized();
        $this->actingAs(User::factory()->create())->get('/perpus/laporan')->assertForbidden();
    }

    public function test_filter_rekap_pdf_dan_csv(): void
    {
        $this->actingAs(User::factory()->create(['email' => config('report.admin_email')]));
        Buku::create(['kode_buku' => 'QA001', 'judul_buku' => '=1+1', 'penulis' => 'Penulis Uji', 'stok' => 4]);
        Buku::create(['kode_buku' => 'QA002', 'judul_buku' => 'Buku Habis', 'penulis' => 'Penulis Uji', 'stok' => 0]);

        $this->get('/perpus/laporan?filter=tersedia')->assertOk()->assertSee('QA001')->assertDontSee('QA002')
            ->assertViewHas('rekap', ['Jumlah judul buku' => 1, 'Total stok buku' => 4, 'Judul tersedia' => 1, 'Judul habis' => 0]);
        $this->get('/perpus/laporan?filter=habis')->assertOk()->assertSee('QA002')->assertDontSee('QA001');
        $preview = $this->get('/perpus/laporan/pdf?filter=tersedia&mode=stream')->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('inline;', $preview->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF-', $preview->getContent());
        $download = $this->get('/perpus/laporan/pdf?filter=habis')->assertOk();
        $this->assertStringStartsWith('attachment;', $download->headers->get('Content-Disposition'));
        $csv = $this->get('/perpus/laporan/excel?filter=tersedia')->assertOk()->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBFNo;", $csv);
        $this->assertStringContainsString("'=1+1", $csv);
        $this->assertStringNotContainsString('QA002', $csv);
        $this->assertDatabaseHas('bukus', ['judul_buku' => '=1+1']);
    }
}
