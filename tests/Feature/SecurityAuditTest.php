<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class SecurityAuditTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $connection = $this->app['db']->connection();
        if ($connection->getDriverName() !== 'sqlite' || $connection->getDatabaseName() !== ':memory:') {
            throw new \RuntimeException('Database uji harus SQLite dalam memori.');
        }
    }

    public function test_judul_dan_penulis_dirender_sebagai_teks_dan_id_tambahan_diabaikan(): void
    {
        $id = $this->postJson('/api/buku', [
            'kode_buku' => 'AUDIT-1', 'judul_buku' => '<b>Judul</b>',
            'penulis' => '<em>Penulis</em>', 'stok' => 2, 'id' => 999,
        ])->assertCreated()->json('data.id');

        $this->assertDatabaseMissing('bukus', ['id' => 999]);
        $response = $this->get('/perpus/buku/'.$id)->assertOk();
        $response->assertSee('<b>Judul</b>')->assertDontSee('<b>Judul</b>', false);
        $response->assertSee('<em>Penulis</em>')->assertDontSee('<em>Penulis</em>', false);
    }

    public function test_pencarian_dan_urutan_laporan_dibatasi(): void
    {
        $this->actingAs(User::factory()->create(['email' => config('report.admin_email')]));
        Buku::create(['kode_buku' => 'A1', 'judul_buku' => "O'Connor", 'penulis' => 'QA', 'stok' => 2]);
        Buku::create(['kode_buku' => 'B1', 'judul_buku' => 'Buku lain', 'penulis' => 'QA', 'stok' => 1]);

        $this->get('/perpus/laporan?q='.urlencode("O'Connor").'&sort=kolom-lain')->assertOk()->assertViewHas('sort', 'id')
            ->assertSee("O'Connor")->assertDontSee('Buku lain');
        $this->get('/perpus/laporan?q='.urlencode("D'Angelo"))->assertOk()->assertSee('Tidak ada buku untuk filter ini.');
        $this->getJson('/perpus/laporan?q[]=kata')->assertUnprocessable()->assertJsonValidationErrors('q');
        $this->assertDatabaseCount('bukus', 2);
    }

    public function test_error_database_tidak_membocorkan_detail(): void
    {
        config(['app.debug' => true]);
        Route::get('/api/uji-respons-database', function () {
            throw new QueryException('sqlite', 'select internal_marker', [], new \RuntimeException('internal_marker'));
        });

        $this->get('/api/uji-respons-database')->assertStatus(500)
            ->assertJsonPath('pesan', 'Terjadi gangguan saat memproses data.')
            ->assertDontSee('internal_marker');
    }

    public function test_tamu_dan_pengguna_biasa_tidak_bisa_mengekspor(): void
    {
        $this->get('/perpus/laporan/pdf')->assertUnauthorized();
        $this->actingAs(User::factory()->create())->get('/perpus/laporan/excel')->assertForbidden();
    }
}
