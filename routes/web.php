<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [HomeController::class, 'shop'])->name('shop');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

Route::get('/ai', [AiController::class, 'index'])->name('ai');
Route::post('/ai/chat', [AiController::class, 'chat'])->name('ai.chat');
Route::post('/api/chat', [AiController::class, 'chat'])->name('api.chat');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    
    Route::get('/produk', [ProdukController::class, 'index'])->name('produk');
    Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
    Route::put('/produk/{id}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');
    
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi');
    
    Route::get('/kasir', [AdminController::class, 'kasir'])->name('kasir');
    Route::post('/kasir', [AdminController::class, 'storeKasir'])->name('kasir.store');
    Route::post('/kasir/{id}/toggle', [AdminController::class, 'toggleKasir'])->name('kasir.toggle');
    
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::post('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    Route::post('/laporan/export-excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');

    Route::get('/pengaturan', [SettingController::class, 'index'])->name('pengaturan');
    Route::post('/pengaturan', [SettingController::class, 'store'])->name('pengaturan.store');
});

Route::middleware(['auth', 'kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/', [KasirController::class, 'index'])->name('dashboard');
    Route::post('/transaksi', [KasirController::class, 'store'])->name('transaksi.store');
    Route::get('/struk/{id}', [KasirController::class, 'struk'])->name('struk');
});

require __DIR__.'/auth.php';
