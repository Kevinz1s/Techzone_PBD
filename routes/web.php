<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MarginPenjualanController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\KartuStokController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication tanpa registrasi mandiri
Auth::routes(['register' => false]);

// Route Admin
Route::middleware(['auth', 'role:1'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

    Route::resource('barang', BarangController::class);
    Route::resource('satuan', SatuanController::class);
    Route::resource('vendor', VendorController::class);
    Route::resource('user', UserController::class);
    Route::resource('margin-penjualan', MarginPenjualanController::class)
    ->except(['show', 'destroy']);

    Route::post('margin-penjualan/{id}/aktifkan',
        [MarginPenjualanController::class, 'aktifkan'])
            ->name('margin-penjualan.aktifkan');
    Route::post(
    'pengadaan/{pengadaan}/detail',
    [PengadaanController::class, 'tambahDetail']
        )->name('pengadaan.detail.store');

    Route::resource('pengadaan', PengadaanController::class);
    Route::get('/penerimaan', [PenerimaanController::class, 'index'])
     ->name('penerimaan.index');

    Route::get('/penerimaan/create', [PenerimaanController::class, 'create'])
        ->name('penerimaan.create');

    Route::post('/penerimaan', [PenerimaanController::class, 'store'])
        ->name('penerimaan.store');

    Route::get('/penerimaan/{id}', [PenerimaanController::class, 'show'])
        ->name('penerimaan.show');

    Route::post('/penerimaan/{id}/detail', [PenerimaanController::class, 'tambahDetail'])
        ->name('penerimaan.detail.store');

    Route::get('/penjualan', [PenjualanController::class, 'index'])
        ->name('penjualan.index');

    Route::get('/penjualan/create', [PenjualanController::class, 'create'])
        ->name('penjualan.create');

    Route::post('/penjualan', [PenjualanController::class, 'store'])
        ->name('penjualan.store');

    Route::get('/penjualan/{id}', [PenjualanController::class, 'show'])
        ->name('penjualan.show');

    Route::post('/penjualan/{id}/detail', [PenjualanController::class, 'tambahDetail'])
        ->name('penjualan.detail.store');
    Route::post('/penjualan/{id}/selesai', [PenjualanController::class, 'selesai'])
        ->name('penjualan.selesai');
    Route::get('/kartu-stok', [KartuStokController::class, 'index'])
        ->name('kartu-stok.index');

    });


// Route Kasir

Route::middleware(['auth','role:2'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/dashboard', [KasirController::class, 'dashboard'])->name('dashboard');

    Route::get('/penjualan/create', [PenjualanController::class, 'create'])->name('penjualan.create');
    Route::post('/penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');
    Route::get('/penjualan/{id}', [PenjualanController::class, 'show'])->name('penjualan.show');
    Route::post('/penjualan/{id}/detail', [PenjualanController::class, 'tambahDetail'])->name('penjualan.detail.store');
    Route::post('/penjualan/{id}/selesai', [PenjualanController::class, 'selesai'])->name('penjualan.selesai');
});
