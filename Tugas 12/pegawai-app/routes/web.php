<?php

use App\Http\Controllers\PegawaiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PegawaiController::class, 'index']);            // halaman utama
Route::get('/tambah', [PegawaiController::class, 'createView']); // form tambah
Route::post('/tambah', [PegawaiController::class, 'create']);    // proses simpan