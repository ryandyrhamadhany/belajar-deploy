<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SimpanAngkaController;
use Illuminate\Support\Facades\Route;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/simpanangka', function () {
    return view('angka');
})->name('angka');

Route::post('/simpan', [SimpanAngkaController::class, 'SimpanAngka'])->name('angka.simpan');
Route::resource('/angka', SimpanAngkaController::class);
