<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LaptopController;
use App\Http\Controllers\KonsultasiController;

Route::get('/konsultasi', [KonsultasiController::class, 'form'])->name('konsultasi.form');
Route::post('/konsultasi', [KonsultasiController::class, 'submit'])->name('konsultasi.submit');
Route::get('/konsultasi/{konsultasi}', [KonsultasiController::class, 'hasil'])->name('konsultasi.hasil');
Route::get('/laptop/{id}', [LaptopController::class, 'detail'])->name('laptop.detail');

