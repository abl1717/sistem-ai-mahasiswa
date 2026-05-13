<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrediksiController;

Route::get('/', [PrediksiController::class, 'index'])->name('home');
Route::post('/prediksi', [PrediksiController::class, 'store'])->name('prediksi.store');
