<?php

use App\Http\Controllers\Admin\AkunController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\FotoProdukController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\StokController;
use App\Http\Controllers\Desain\DesainKustomController;
use App\Http\Controllers\Desain\EditorDesainController;
use App\Http\Controllers\Desain\TemplatDesainController;
use App\Http\Controllers\KatalogController;
use Illuminate\Support\Facades\Route;

// Pelanggan / Publik
Route::get('/', [KatalogController::class, 'index'])->name('home');
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/katalog/{id}', [KatalogController::class, 'show'])->whereNumber('id')->name('katalog.show');

// Studio Desain Furnitur 2D
Route::prefix('desain')->name('desain.')->group(function () {
    Route::get('/templat', [TemplatDesainController::class, 'index'])->name('templat.index');
    Route::get('/editor/{id}', [EditorDesainController::class, 'show'])->whereNumber('id')->name('editor');
    Route::post('/simpan', [DesainKustomController::class, 'store'])->name('simpan');
    Route::get('/{token}', [DesainKustomController::class, 'showByToken'])
        ->whereUuid('token')
        ->name('show');
});

// Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware('auth:admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', fn () => redirect()->route('admin.produk.index'))->name('dashboard');

        Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
        Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');
        Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
        Route::get('/produk/{id}/edit', [ProdukController::class, 'edit'])->whereNumber('id')->name('produk.edit');
        Route::put('/produk/{id}', [ProdukController::class, 'update'])->whereNumber('id')->name('produk.update');
        Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->whereNumber('id')->name('produk.destroy');

        Route::get('/produk/{id}/foto', [FotoProdukController::class, 'edit'])->whereNumber('id')->name('produk.foto.edit');
        Route::post('/produk/{id}/foto', [FotoProdukController::class, 'update'])->whereNumber('id')->name('produk.foto.update');

        Route::get('/stok', [StokController::class, 'index'])->name('stok.index');
        Route::get('/stok/{id}/edit', [StokController::class, 'edit'])->whereNumber('id')->name('stok.edit');
        Route::put('/stok/{id}', [StokController::class, 'update'])->whereNumber('id')->name('stok.update');

        Route::get('/akun', [AkunController::class, 'edit'])->name('akun.edit');
        Route::put('/akun/username', [AkunController::class, 'updateUsername'])->name('akun.username.update');
        Route::put('/akun/password', [AkunController::class, 'updatePassword'])->name('akun.password.update');
    });
});
