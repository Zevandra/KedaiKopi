<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\laporan_controller;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\ReturController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\MarginController;
use App\Http\Controllers\AuthController;


// Route untuk Halaman Utama (Welcome)
Route::get('/', function () {
    return view('welcome');
});

// Route untuk Halaman Laporan Stok
Route::get('/laporan', [laporan_controller::class, 'index']);

// Route untuk Halaman Kasir
Route::get('/kasir', function () {
    // Karena halaman kasir butuh daftar produk untuk dropdown, kita harus kirimkan datanya
    $produk_list = \Illuminate\Support\Facades\DB::table('produk')->get();
    return view('kasir', compact('produk_list'));
});

// Route untuk Proses Form (CREATE, DELETE, UPDATE)
Route::post('/laporan/store', [laporan_controller::class, 'store']);
Route::get('/laporan/hapus/{id}', [laporan_controller::class, 'hapus']);
Route::post('/laporan/update', [laporan_controller::class, 'update']);

Route::get('/pengadaan', [PengadaanController::class, 'index'])->name('pengadaan.index');
Route::post('/pengadaan', [PengadaanController::class, 'store'])->name('pengadaan.store');

Route::delete('/pengadaan/{id}', [PengadaanController::class, 'destroy'])->name('pengadaan.destroy');

Route::get('/penerimaan', [PenerimaanController::class, 'index'])->name('penerimaan.index');
Route::post('/penerimaan', [PenerimaanController::class, 'store'])->name('penerimaan.store');

Route::get('/master/{tabel}', [MasterController::class, 'show'])->name('master.show');

Route::get('/retur', [ReturController::class, 'index'])->name('retur.index');
Route::post('/retur', [ReturController::class, 'store'])->name('retur.store');
Route::delete('/retur/{id}', [ReturController::class, 'destroy'])->name('retur.destroy');

Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
Route::patch('/produk/{id}/status', [ProdukController::class, 'toggleStatus'])->name('produk.toggleStatus');

Route::get('/margin', [MarginController::class, 'index'])->name('margin.index');
Route::post('/margin', [MarginController::class, 'store'])->name('margin.store');
Route::patch('/margin/{id}/aktif', [MarginController::class, 'aktifkan'])->name('margin.aktifkan');

Route::get('/kasir', function () {
    $produk_list = \Illuminate\Support\Facades\DB::table('produk')
        ->where('status', 'aktif')
        ->get();

    $margin_aktif = \Illuminate\Support\Facades\DB::table('margin_penjualan')
        ->where('status', 'aktif')
        ->first();

    return view('kasir', compact('produk_list', 'margin_aktif'));
});

Route::get('/', [AuthController::class, 'showLogin']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');