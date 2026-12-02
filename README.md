# Pertemuan 19 · Laporan Audit E-Perpustakaan

PHP 8.4.27, Laravel 12.74.0, DomPDF 3.1.2. Basis data MariaDB lv_tugas19. Halaman utama mengarah ke http://127.0.0.1:8119/perpus/katalog-api. Laporan terlindungi di /perpus/laporan, /perpus/laporan/pdf, dan /perpus/laporan/excel. Katalog, detail /perpus/buku/{id}, CRUD /api/buku, logging, halaman 404 dan ekspor diteruskan dari tugas 17.

## Tujuan dan ruang lingkup

Audit meninjau pengambilan data, input pengguna, rendering Blade dan DOM, mass assignment, konfigurasi sesi, pembatasan laporan, serta penanganan kegagalan database di salinan lokal. Tabel ini menggunakan format usulan karena bagian tugas menyebut Lembar Kerja Mahasiswa tanpa menyediakan templat kolom tersendiri. Pemeriksaan memakai telaah source, feature test SQLite dalam memori, HTTP lokal, dan inspeksi DOM Chrome. Input uji terdiri dari karakter kutip dan teks markup inert.

## Lembar kerja

| Pemeriksaan | Lokasi dan temuan awal | Perbaikan atau kontrol | Hasil yang diharapkan |
|---|---|---|---|
| Rendering | public/academic-api.js baris 102 dan 119 sudah menggunakan textContent. Blade detail memakai output escaped. | Pertahankan escaping dan uji dua bidang teks. | Tanda kurung sudut terlihat sebagai teks, tanpa elemen baru di DOM. |
| Pencarian | LaporanBukuController memakai orderBy dengan kolom tetap. Pencarian katalog sebelumnya hanya di browser. | Pencarian laporan memakai validasi, kelompok kondisi Eloquent dan whitelist sort. PDF dan CSV menerima kueri yang sama. | Apostrof diperlakukan sebagai bagian nama. Urutan asing kembali ke id. |
| Kesalahan database | bootstrap/app.php sebelumnya memilih format JSON tanpa respons generik khusus QueryException. Dengan APP_DEBUG=true detail diagnostik berpotensi tampil. | Gunakan APP_DEBUG=false, pisahkan detail log dari respons, dan gunakan 500 generik. | Respons web dan API memakai pesan generik. |
| Mass assignment | Buku.php sudah memiliki fillable. BukuApiController.php baris 115 pada baseline mengisi model dari data tervalidasi. | Pertahankan kontrol dan uji id tambahan. | ID tetap ditentukan database. |
| CSRF | Rute web katalog, detail dan laporan menggunakan GET. Perubahan buku melalui API stateless. | CSRF relevan pada form komentar latihan dan diverifikasi terpisah di sana. | POST tanpa token ke form komentar mendapat 419. |
| Sesi dan kredensial | config/session.php baris 185 memakai HttpOnly dan baris 202 memakai SameSite=Lax. ReportAdminSeeder memakai Hash::make. | Pertahankan default cookie lokal HTTP. Pada lingkungan HTTPS, aktifkan Secure. | Cookie dapat dipakai pada localhost. |
| Otorisasi | routes/web.php memakai auth.basic dan can:export-reports. | Verifikasi pembatasan laporan dan ekspor. HTTP Basic mengandalkan autentikasi Laravel. Aplikasi memakai akses Basic untuk laporan dan tidak menyediakan halaman login atau logout tersendiri. | Tamu menerima 401 dan akun biasa menerima 403. |
| Risiko tersisa | CRUD API stateless proyek dasar tersedia untuk klien lokal tanpa autentikasi. | Risiko dicatat dalam batas audit. | Baseline tetap kompatibel untuk praktikum lokal. |

## Sebelum dan sesudah

Sebelumnya pencarian laporan berawal dari Buku::query()->orderBy('id'). Sekarang q lolos validasi sebagai string sebelum menjadi nilai parameter dalam kondisi where dan orWhere. Hanya id, judul_buku dan stok bisa dipakai untuk orderBy. Sebelumnya konfigurasi exception memakai shouldRenderJsonWhen. Sekarang QueryException juga dipetakan ke respons generik, sementara log Laravel tetap merekam detail diagnostik.

File audit yang dibuat atau diubah meliputi LaporanBukuController.php, bootstrap/app.php, laporan_buku.blade.php, errors/500.blade.php, SecurityAuditTest.php, .env.example dan konfigurasi lokal .env. DomPDF dan empat migrasi standar/katalog diwarisi dari tugas 17. Artefak uji tersimpan di bukti.

## Keterbatasan dan kesimpulan

Temuan menunjukkan kontrol yang diuji bekerja untuk skenario di laporan. Pemeriksaan difokuskan pada localhost dengan input defensif inert. Cakupan tidak mencakup simulasi eksploitasi, konfigurasi TLS nyata atau sistem produksi. Penggunaan HTTP Basic pada localhost memakai akun laporan dari .env. Jalankan php artisan serve --host=127.0.0.1 --port=8119 dari folder ini.

## Pemeriksaan browser

Chrome membaca teks judul dan penulis yang mengandung markup inert dari DOM, lalu memeriksa ketiadaan elemen b dan em yang berasal dari dua nilai tersebut. Bukti tampilan tersedia di bukti/escaping-detail.png. Pencarian O’Connor menampilkan satu buku uji dan D’Angelo menampilkan hasil kosong. Parameter urutan asing memakai id. Bukti pencarian tersedia di bukti/pencarian-literal.png. Input id tambahan diabaikan. Skenario pengujian mock kegagalan database memverifikasi respons HTTP 500 generik meski mode debug saat pengujian diaktifkan.

## Output pengujian aktual

### php artisan test --filter=SecurityAuditTest --do-not-cache-result



       PASS  Tests\Feature\SecurityAuditTest
      ✓ judul dan penulis dirender sebagai teks dan id tambahan diabaikan                                           11.83s
      ✓ pencarian dan urutan laporan dibatasi                                                                        3.50s
      ✓ error database tidak membocorkan detail                                                                      1.59s
      ✓ tamu dan pengguna biasa tidak bisa mengekspor                                                                0.77s

      Tests:    4 passed (22 assertions)
      Duration: 28.01s

### php artisan test --do-not-cache-result

    PASS  Tests\Unit\ExampleTest
      ✓ that true is true                                                                                            0.09s

       PASS  Tests\Feature\ExampleTest
      ✓ client and crud                                                                                              2.23s
      ✓ validation without accept header                                                                             0.21s

       PASS  Tests\Feature\LaporanBukuTest
      ✓ akses laporan dan ekspor dibatasi                                                                            0.75s
      ✓ filter rekap pdf dan csv                                                                                    17.37s

       PASS  Tests\Feature\PerpustakaanTest
      ✓ positive katalog dan detail buku                                                                             0.15s
      ✓ exception stok ditangani dan dicatat with data set "negatif"                                                 1.37s
      ✓ exception stok ditangani dan dicatat with data set "kosong"                                                  0.13s
      ✓ exception stok ditangani dan dicatat with data set "teks"                                                    0.09s
      ✓ exception stok ditangani dan dicatat with data set "boolean"                                                 0.11s
      ✓ exception stok ditangani dan dicatat with data set "pecahan"                                                 0.18s
      ✓ negative detail web dan api menghasilkan 404                                                                 0.27s
      ✓ kode duplikat ditolak dan stok update tidak berubah                                                          0.14s


       PASS  Tests\Feature\SecurityAuditTest
      ✓ judul dan penulis dirender sebagai teks dan id tambahan diabaikan                                            0.14s
      ✓ pencarian dan urutan laporan dibatasi                                                                        0.18s
      ✓ error database tidak membocorkan detail                                                                      0.10s
      ✓ tamu dan pengguna biasa tidak bisa mengekspor                                                                0.11s

      Tests:    17 passed (126 assertions)
      Duration: 24.60s

Catatan log aplikasi lokal diperiksa setelah uji HTTP. Entri local.ERROR yang tercatat: 0. Pengujian otomatis menulis log ke stderr.
