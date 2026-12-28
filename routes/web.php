<?php

use Illuminate\Support\Facades\Route;
use App\Models\AdminKlinik;
use App\Models\Dokter;
use App\Models\Poli;
use App\Models\SesiJadwal;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dokter', function () {
    return view('dokter', [
        'dokter' => Dokter::with('poli', 'admin')->get(),
        'admin'  => AdminKlinik::all(),
        'poli'   => Poli::all(),
        'jadwal' => SesiJadwal::with('dokter', 'admin')->get(),
    ]);
});

//ZAY

//ADIS