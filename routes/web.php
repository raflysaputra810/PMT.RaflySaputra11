<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController; // <--- PENTING: Tambahkan ini
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasterProdukController;
use App\Http\Controllers\DataProduksiController;
use App\Http\Controllers\InputQcController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| 1. ROUTE PUBLIC (Bisa diakses tanpa Login)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout'); // <--- Ini yang bikin error tadi hilang

/*
|--------------------------------------------------------------------------
| 2. ROUTE PRIVATE (Harus Login Dulu)
|--------------------------------------------------------------------------
| Semua route di dalam grup ini terproteksi oleh middleware 'auth'
*/
Route::middleware(['auth'])->group(function () {

    // --- DASHBOARD ---
    Route::get('/', [DashboardController::class, 'index']); // Akses root langsung ke dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- ROUTE MASTER PRODUK ---
    Route::get('/master-produk', [MasterProdukController::class, 'index'])->name('master-produk.index');
    Route::get('/master-produk/create', [MasterProdukController::class, 'create'])->name('master-produk.create');
    Route::post('/master-produk/simpan', [MasterProdukController::class, 'store'])->name('master-produk.store');
    Route::get('/master-produk/edit/{id}', [MasterProdukController::class, 'edit'])->name('master-produk.edit');
    Route::put('/master-produk/update/{id}', [MasterProdukController::class, 'update'])->name('master-produk.update');
    Route::delete('/master-produk/delete/{id}', [MasterProdukController::class, 'destroy'])->name('master-produk.destroy');

    // --- ROUTE DATA PRODUKSI ---
    Route::get('/data-produksi', [DataProduksiController::class, 'index'])->name('data-produksi.index');
    Route::get('/data-produksi/create', [DataProduksiController::class, 'create'])->name('data-produksi.create');
    Route::post('/data-produksi/simpan', [DataProduksiController::class, 'store'])->name('data-produksi.store');
    Route::get('/data-produksi/edit/{id}', [DataProduksiController::class, 'edit'])->name('data-produksi.edit');
    Route::put('/data-produksi/update/{id}', [DataProduksiController::class, 'update'])->name('data-produksi.update');
    Route::delete('/data-produksi/delete/{id}', [DataProduksiController::class, 'destroy'])->name('data-produksi.destroy');

    // --- ROUTE INPUT QC ---
    Route::get('/input-qc', [InputQcController::class, 'index'])->name('input-qc.index');
    Route::get('/input-qc/create', [InputQcController::class, 'create'])->name('input-qc.create');
    Route::post('/input-qc/simpan', [InputQcController::class, 'store'])->name('input-qc.store');
    Route::get('/input-qc/edit/{id}', [InputQcController::class, 'edit'])->name('input-qc.edit');
    Route::put('/input-qc/update/{id}', [InputQcController::class, 'update'])->name('input-qc.update');
    Route::delete('/input-qc/delete/{id}', [InputQcController::class, 'destroy'])->name('input-qc.destroy');

    // --- ROUTE LAPORAN ---
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');

    // --- ROUTE MANAJEMEN USER ---
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users/simpan', [UserController::class, 'store'])->name('users.store');
    Route::delete('/users/delete/{id}', [UserController::class, 'destroy'])->name('users.destroy');

});