<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\FuzzyController;
use App\Http\Controllers\SettingFuzzyController;

// Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('landing');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Master Data Barang
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
    Route::put('/barang/{id}', [BarangController::class, 'update'])->name('barang.update');
    Route::delete('/barang/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');

    // Master Data Penjualan
    Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
    Route::post('/penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');
    Route::delete('/penjualan/{id}', [PenjualanController::class, 'destroy'])->name('penjualan.destroy');
    Route::get('/penjualan/export-csv', [PenjualanController::class, 'exportCsv'])->name('penjualan.exportCsv');
    Route::get('/penjualan/print', [PenjualanController::class, 'printReport'])->name('penjualan.printReport');

    // Menu Kasir (POS)
    Route::get('/kasir', [\App\Http\Controllers\KasirController::class, 'index'])->name('kasir.index');
    Route::post('/kasir/checkout', [\App\Http\Controllers\KasirController::class, 'checkout'])->name('kasir.checkout');

    // Mesin Kalkulator Fuzzy
    Route::get('/fuzzy', [FuzzyController::class, 'index'])->name('fuzzy.index');
    Route::post('/fuzzy/hitung', [FuzzyController::class, 'hitung'])->name('fuzzy.hitung');

    // Konfigurasi Fuzzy
    Route::get('/setting', [SettingFuzzyController::class, 'index'])->name('setting.index');
    Route::put('/setting/variable/{id}', [SettingFuzzyController::class, 'updateVariable'])->name('setting.updateVariable');
    Route::put('/setting/rule/{id}', [SettingFuzzyController::class, 'updateRule'])->name('setting.updateRule');
});
