<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Lampu22Controller;
use App\Http\Controllers\Dht22Controller;

Route::get('/', function () {
    return view('welcome');
});

// =====================
// ROUTE KONTROL LED
// =====================

// ON / OFF per LED
Route::get('/led/{id}/on',  [Lampu22Controller::class, 'on']);
Route::get('/led/{id}/off', [Lampu22Controller::class, 'off']);

// AUTO ALL LED
Route::get('/led/auto/on',  [Lampu22Controller::class, 'autoOn']);
Route::get('/led/auto/off', [Lampu22Controller::class, 'autoOff']);

// Cek status LED
Route::get('/led/status',   [Lampu22Controller::class, 'status']);

// Panel tampilan LED
Route::get('/panel', function () {
    return view('led');
});

// =====================
// ROUTE DHT22
// =====================

// Kirim data dari ESP
Route::get('/update-data/{tmp}/{hmd}', [Dht22Controller::class, 'updateData']);

// Ambil data ke dashboard
Route::get('/get-data', [Dht22Controller::class, 'getData']);

// Simpan nilai maksimal
Route::post('/update-nilai-maksimal', [Dht22Controller::class, 'updateNilaiMaksimal']);
