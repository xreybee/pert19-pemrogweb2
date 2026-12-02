# Laporan Tugas Pertemuan 16 — E-Perpustakaan Kampus

Mata kuliah Pemrograman Web 2. Modul Teknik Pengujian dan Debugging pada Aplikasi Web karya Septa, S.Kom., M.Kom.

## Identitas dan tujuan

Proyek Laravel 12.74.0 dengan PHP 8.4.27 di LARAVEL/pert16/tugas. Basis data lokal menggunakan MariaDB lv_tugas16 dengan lima buku yang dipindahkan dari SQLite. Bukti pengujian awal di bawah dicatat sebelum perpindahan. Proyek ini melanjutkan katalog buku tugas Pertemuan 15. Pengujian bertujuan memastikan input stok tidak wajar ditolak dengan respons yang jelas, pencatatan tetap berjalan, dan buku yang tidak ditemukan menghasilkan 404.

## Metode

- Jalankan dua permintaan pada salinan awal sebelum perbaikan. Uji penyimpanan memakai transaksi yang di-rollback.
- Jalankan feature test terhadap SQLite dalam memori. Guard memeriksa driver dan nama database sebelum RefreshDatabase bekerja.
- Jalankan server Artisan di 127.0.0.1:8116. Buka katalog, klik Detail dan tautan halaman buku di Chrome, lalu periksa 404 kustom. Kirim ulang permintaan HTTP kasus batas dan baca storage/logs/laravel.log.

## Implementasi MVC dan error handling

BukuApiController memvalidasi atribut dan memastikan stok merupakan integer atau string integer dari formulir. Aturan required, integer, min dan max menangani nilai kosong, bukan angka, negatif, serta nilai yang melampaui batas. PATCH dapat mengabaikan stok jika kolom tersebut tidak dikirim. Controller melempar Exception ketika stok tidak wajar. Catch mencatat konteks di log dan mengembalikan JSON 422 dengan errors.stok. Kode duplikat ditolak oleh validasi unique dan benturan indeks unik saat penyimpanan juga dipetakan ke 422. Model Buku tetap menggunakan Eloquent.

BukuController mencari buku dengan parameter ID dan meneruskan model ke perpus_detail_buku.blade.php. Jika buku tidak ditemukan, abort(404) memicu errors/404.blade.php. API detail buku yang tidak ditemukan tetap menggunakan format status, pesan, dan data. Handler di bootstrap/app.php memastikan error framework pada /api menghasilkan JSON. Lingkungan lokal memakai APP_DEBUG=false agar respons framework tidak memuat stack trace.

## Temuan debugging

| No | Nama fitur | URL atau skenario uji | Jenis error dan penyebab | Solusi atau perbaikan kode | Status hasil uji |
|---|---|---|---|---|---|
| 1 | Penyimpanan stok | POST /api/buku dengan stok true | Kesalahan validasi tipe. Aturan integer memakai FILTER_VALIDATE_INT bawaan, sehingga true lolos sebagai 1. Uji awal menghasilkan 201. | Periksa jenis nilai sebelum penyimpanan, lempar pengecualian, catat error, dan kembalikan 422. | PASS. Uji boolean, kosong, negatif, teks, dan pecahan memeriksa 422 dan log. |
| 2 | Respons untuk URL API asing | GET /api/rute-tidak-terdaftar tanpa Accept JSON | Negosiasi respons. Rute tidak cocok sehingga controller tidak berjalan. Handler bawaan mengembalikan HTML karena request tidak meminta JSON. | Tentukan format JSON berdasarkan prefix api melalui shouldRenderJsonWhen. | PASS. HTTP 404 dengan Content-Type application/json. |

### Kode sebelum dan sesudah

**Temuan 1.** Sebelumnya tipe stok hanya diperiksa dengan aturan berikut.

    'stok' => "$presence|integer|min:0|max:4294967295",
    // Setelah validasi, langsung simpan
    $item->fill($validator->validated())->save();

Pemeriksaan tipe ditambahkan di dalam try, sebelum penyimpanan. Catch menggabungkan pesan dengan kesalahan validasi lainnya.

    $stok = $request->input('stok');
    if ($stok !== null && !is_int($stok) && !is_string($stok)) {
        throw new \Exception('Stok harus berupa bilangan bulat.');
    }

**Temuan 2.** Sebelumnya blok withExceptions kosong. Sesudah perbaikan, handler memilih JSON untuk jalur API atau jika klien meminta JSON.

    $exceptions->shouldRenderJsonWhen(
        fn (Request $request) => $request->is('api', 'api/*') || $request->expectsJson()
    );

## Menjalankan proyek

Dari folder ini jalankan php artisan serve --host=127.0.0.1 --port=8116. Jika menyiapkan ulang di mesin lain, jalankan composer install, salin .env.example ke .env, siapkan database MariaDB lv_tugas16, lalu jalankan php artisan key:generate dan php artisan migrate --seed.

| Metode | Rute | Fungsi |
|---|---|---|
| GET | / | Arahkan ke katalog |
| GET | /perpus/katalog-api | Katalog buku |
| GET | /perpus/buku/{id} | Halaman detail buku |
| GET, POST | /api/buku | Daftar dan tambah buku |
| GET, PUT, PATCH, DELETE | /api/buku/{buku} | Detail, ganti, ubah sebagian, atau hapus buku |
| GET | /up | Status aplikasi Laravel |

## Kesimpulan

Kasus stok tidak wajar menghasilkan HTTP 422 tanpa mengubah data. Kasus buku hilang menampilkan 404 yang sesuai untuk web dan API. Pengujian juga menegaskan CRUD, penolakan kode duplikat, dan pemuatan katalog.

## Bukti eksekusi

### Uji awal

    POST stok=true: HTTP 201 hasil_stok=1
    GET /api/rute-tidak-terdaftar tanpa Accept: HTTP 404 text/html; charset=utf-8


### php artisan test --filter=PerpustakaanTest --do-not-cache-result

    PASS  Tests\Feature\PerpustakaanTest
      ✓ positive katalog dan detail buku                                                                            10.37s
      ✓ exception stok ditangani dan dicatat with data set "negatif"                                                 2.48s
      ✓ exception stok ditangani dan dicatat with data set "kosong"                                                  0.20s
      ✓ exception stok ditangani dan dicatat with data set "teks"                                                    0.20s
      ✓ exception stok ditangani dan dicatat with data set "boolean"                                                 0.24s
      ✓ exception stok ditangani dan dicatat with data set "pecahan"                                                 0.23s
      ✓ negative detail web dan api menghasilkan 404                                                                 0.25s
      ✓ kode duplikat ditolak dan stok update tidak berubah                                                          0.47s
    
      Tests:    8 passed (50 assertions)
      Duration: 24.45s


### php artisan test --do-not-cache-result

    PASS  Tests\Unit\ExampleTest
      ✓ that true is true                                                                                            0.05s
    
       PASS  Tests\Feature\ExampleTest
      ✓ client and crud                                                                                              2.81s
      ✓ validation without accept header                                                                             0.17s
    
       PASS  Tests\Feature\PerpustakaanTest
      ✓ positive katalog dan detail buku                                                                             0.51s
      ✓ exception stok ditangani dan dicatat with data set "negatif"                                                 0.46s
      ✓ exception stok ditangani dan dicatat with data set "kosong"                                                  0.21s
      ✓ exception stok ditangani dan dicatat with data set "teks"                                                    0.18s
      ✓ exception stok ditangani dan dicatat with data set "boolean"                                                 0.13s
      ✓ exception stok ditangani dan dicatat with data set "pecahan"                                                 0.12s
      ✓ negative detail web dan api menghasilkan 404                                                                 0.15s
      ✓ kode duplikat ditolak dan stok update tidak berubah                                                          0.22s
    
      Tests:    11 passed (81 assertions)
      Duration: 6.20s


### Chrome dan HTTP

    BROWSER PASS: katalog 5 buku dan tautan detail
    BROWSER PASS: halaman 404 kustom
    HTTP PASS: stok boolean 422, rute API asing 404 JSON


### storage/logs/laravel.log

    [2026-12-02 08:44:50] local.ERROR: Stok buku tidak valid. {"buku_id":null,"metode":"POST"}

