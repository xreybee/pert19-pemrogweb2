<?php

use App\Http\Controllers\Api\BukuApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('buku', BukuApiController::class);
