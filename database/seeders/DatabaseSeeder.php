<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $sample = [
            ['BK001', 'Dasar Algoritma', 'Rinaldi Munir', 8],
            ['BK002', 'Jaringan Komputer', 'Andrew Tanenbaum', 5],
            ['BK003', 'Sistem Basis Data', 'Abraham Silberschatz', 0],
            ['BK004', 'Pemrograman Web', 'Abdul Kadir', 4],
            ['BK005', 'Rekayasa Perangkat Lunak', 'Ian Sommerville', 0],
        ];

        foreach ($sample as [$code, $name, $description, $number]) {
            Buku::firstOrCreate(['kode_buku' => $code], ['judul_buku' => $name, 'penulis' => $description, 'stok' => $number]);
        }
    }
}
