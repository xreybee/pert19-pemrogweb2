<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $connection = $this->app['db']->connection();

        if ($connection->getDriverName() !== 'sqlite' || $connection->getDatabaseName() !== ':memory:') {
            throw new \RuntimeException('Pengujian ini memerlukan SQLite dalam memori.');
        }
    }

    public function test_client_and_crud(): void
    {
        $this->get('/')->assertRedirect('/perpus/katalog-api');
        $this->get('/perpus/katalog-api')->assertOk()->assertSee('/api/buku');
        $this->getJson('/api/buku')->assertOk()->assertJsonCount(0, 'data');
        $data = ['kode_buku' => 'BK001', 'judul_buku' => 'Dasar Algoritma', 'penulis' => 'Rinaldi Munir', 'stok' => 8];
        $id = $this->postJson('/api/buku', $data)->assertCreated()->json('data.id');
        $url = '/api/buku/'.$id;
        $this->getJson($url)->assertOk()->assertJsonPath('data.kode_buku', $data['kode_buku']);
        $this->putJson($url, $data)->assertOk();
        $this->patchJson($url, ['judul_buku' => 'Data baru'])->assertOk()->assertJsonPath('data.judul_buku', 'Data baru');
        $this->deleteJson($url)->assertOk();
        $this->getJson($url)->assertNotFound()->assertJsonPath('status', false);
        $this->putJson($url, $data)->assertNotFound();
        $this->deleteJson($url)->assertNotFound();
    }

    public function test_validation_without_accept_header(): void
    {
        $data = ['kode_buku' => 'BK001', 'judul_buku' => 'Dasar Algoritma', 'penulis' => 'Rinaldi Munir', 'stok' => 8];
        $this->post('/api/buku')->assertUnprocessable()->assertJsonValidationErrors(['kode_buku', 'judul_buku', 'penulis', 'stok']);
        $this->postJson('/api/buku', $data)->assertCreated();
        $this->postJson('/api/buku', $data)->assertUnprocessable()->assertJsonValidationErrors('kode_buku');
        $data['kode_buku'] = 'UNIK';
        $data['stok'] = -1;
        $this->postJson('/api/buku', $data)->assertUnprocessable()->assertJsonValidationErrors('stok');
    }
}
