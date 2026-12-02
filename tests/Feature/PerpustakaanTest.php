<?php

namespace Tests\Feature;

use App\Models\Buku;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PerpustakaanTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $connection = $this->app['db']->connection();
        if ($connection->getDriverName() !== 'sqlite' || $connection->getDatabaseName() !== ':memory:') {
            throw new \RuntimeException('Pengujian ini memerlukan SQLite dalam memori.');
        }
    }

    public function test_positive_katalog_dan_detail_buku(): void
    {
        $this->get('/perpus/katalog-api')->assertStatus(200)->assertSee('Katalog Buku E-Perpustakaan');
        $buku = Buku::create($this->payload());
        $this->get('/perpus/buku/'.$buku->id)->assertStatus(200)->assertSee('Dasar Laravel');
    }

    #[DataProvider('stokTidakValid')]
    public function test_exception_stok_ditangani_dan_dicatat(mixed $stok): void
    {
        Log::spy();
        $this->postJson('/api/buku', [...$this->payload(), 'stok' => $stok])
            ->assertStatus(422)->assertJsonPath('status', false)->assertJsonValidationErrors('stok');
        $this->assertDatabaseMissing('bukus', ['kode_buku' => 'QA16']);
        Log::shouldHaveReceived('error')->once()
            ->with('Stok buku tidak valid.', ['buku_id' => null, 'metode' => 'POST']);
    }

    public static function stokTidakValid(): array
    {
        return ['negatif' => [-1], 'kosong' => [''], 'teks' => ['abc'], 'boolean' => [true], 'pecahan' => [1.5]];
    }

    public function test_negative_detail_web_dan_api_menghasilkan_404(): void
    {
        $this->get('/perpus/buku/999999')->assertStatus(404)->assertSee('Buku atau Halaman Tidak Ditemukan');
        $this->get('/api/buku/999999')->assertStatus(404)->assertJsonPath('status', false);
        $this->get('/api/rute-tidak-terdaftar')->assertStatus(404)->assertHeader('Content-Type', 'application/json');
    }

    public function test_kode_duplikat_ditolak_dan_stok_update_tidak_berubah(): void
    {
        $buku = Buku::create($this->payload());
        $this->postJson('/api/buku', $this->payload())->assertStatus(422)->assertJsonValidationErrors('kode_buku');
        $this->patchJson('/api/buku/'.$buku->id, ['stok' => -1])->assertStatus(422)->assertJsonValidationErrors('stok');
        $this->assertDatabaseHas('bukus', ['id' => $buku->id, 'stok' => 3]);
        $this->patchJson('/api/buku/'.$buku->id, ['stok' => '5'])->assertOk()->assertJsonPath('data.stok', 5);
    }

    private function payload(): array
    {
        return ['kode_buku' => 'QA16', 'judul_buku' => 'Dasar Laravel', 'penulis' => 'Tim QA', 'stok' => 3];
    }
}
