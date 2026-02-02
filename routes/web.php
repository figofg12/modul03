<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\MahasiswaController;

Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

use App\Http\Controllers\DosenController;

Route::get('/dosen', [DosenController::class, 'index']);
