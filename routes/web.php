<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenggunaController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::middleware('auth')->group(function () {
    Route::resource('pelanggan', PelangganController::class)
        ->parameters(['pelanggan' => 'pelanggan'])->except('show');
    Route::get('pesanan/{pesanan}/struk',[PesananController::class, 'struk'])
        ->name('pesanan.struk');
    Route::resource('pesanan', PesananController::class)
        ->parameters(['pesanan' => 'pesanan']);

    Route::middleware('admin')->group(function () {
        Route::resource('kategori', KategoriController::class)
            ->parameters(['kategori' => 'kategori'])->except('show');
        Route::resource('produk', ProdukController::class)
            ->parameters(['produk' => 'produk'])->except('show');
        Route::get('laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');
        Route::get('pengguna', [PenggunaController::class, 'index'])
        ->name('pengguna.index');
        Route::put('pengguna/{user}', [PenggunaController::class, 'update'])
        ->name('pengguna.update');
    });
});
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
