<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('components.dashboard');
});

Route::get('/DataAnggota', function () {
    return view('DataAnggota');
});

Route::get('/DataBuku', function () {
    return view('DataBuku');
});

Route::get('/DataLaporan', function () {
    return view('DataLaporan');
});

Route::get('/DataPengambilan', function () {
    return view('DataPengambilan');
});

Route::get('/DataPinjaman', function () {
    return view('DataPinjaman');
});

Route::get('/KatalogBuku', function () {
    return view('KatalogBuku');
});

Route::get('/RiwayatPeminjaman', function () {
    return view('RiwayatPeminjaman');
});
