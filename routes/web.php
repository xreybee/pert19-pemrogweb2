<?php

use App\Http\Controllers\BukuController;
use App\Http\Controllers\LaporanBukuController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/perpus/katalog-api');
Route::view('/perpus/katalog-api', 'perpus_katalog_api')->name('perpus.catalog');
Route::get('/perpus/buku/{id}', [BukuController::class, 'show'])->name('perpus.buku.show');

Route::middleware(['auth.basic', 'can:export-reports'])->prefix('perpus/laporan')->group(function () {
    Route::get('/', [LaporanBukuController::class, 'index'])->name('perpus.laporan');
    Route::get('/pdf', [LaporanBukuController::class, 'exportPdf'])->name('perpus.laporan.pdf');
    Route::get('/excel', [LaporanBukuController::class, 'exportExcel'])->name('perpus.laporan.excel');
});
