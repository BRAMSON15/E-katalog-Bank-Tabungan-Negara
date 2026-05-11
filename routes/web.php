<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\PermintaanController as AdminPermintaanController;
use App\Http\Controllers\User\KatalogController;
use App\Http\Controllers\User\PermintaanController as UserPermintaanController;

use App\Http\Controllers\Admin\RiwayatStokController;
use App\Http\Controllers\Admin\UserController;

Route::get('/', fn() => redirect()->route('login'));

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/kategori', fn() => redirect()->route('admin.barang.index'))->name('kategori.index');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
    Route::put('/barang/{barang}', [BarangController::class, 'update'])->name('barang.update');
    Route::delete('/barang/{barang}', [BarangController::class, 'destroy'])->name('barang.destroy');
    Route::post('/barang/bulk-delete', [BarangController::class, 'bulkDelete'])->name('barang.bulk-delete');

    Route::get('/permintaan', [AdminPermintaanController::class, 'index'])->name('permintaan.index');
    Route::get('/permintaan/{permintaan}', [AdminPermintaanController::class, 'show'])->name('permintaan.show');
    Route::post('/permintaan/{permintaan}/verifikasi', [AdminPermintaanController::class, 'verifikasi'])->name('permintaan.verifikasi');

    Route::get('/riwayat-stok', [RiwayatStokController::class, 'index'])->name('riwayat-stok.index');
    Route::get('/riwayat-stok/export-pdf', [RiwayatStokController::class, 'exportPdf'])->name('riwayat-stok.export-pdf');
    Route::get('/riwayat-stok/export-excel', [RiwayatStokController::class, 'exportExcel'])->name('riwayat-stok.export-excel');

    Route::get('/user', [UserController::class, 'index'])->name('user.index');
    Route::post('/user', [UserController::class, 'store'])->name('user.store');
    Route::put('/user/{user}', [UserController::class, 'update'])->name('user.update');
    Route::delete('/user/{user}', [UserController::class, 'destroy'])->name('user.destroy');
});

// User routes
Route::prefix('user')->name('user.')->middleware(['auth'])->group(function () {
    Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');
    Route::get('/permintaan', [UserPermintaanController::class, 'index'])->name('permintaan.index');
    Route::get('/permintaan/buat', [UserPermintaanController::class, 'create'])->name('permintaan.create');
    Route::post('/permintaan', [UserPermintaanController::class, 'store'])->name('permintaan.store');
    Route::get('/permintaan/{permintaan}', [UserPermintaanController::class, 'show'])->name('permintaan.show');
});
