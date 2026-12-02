<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RuangController;
use App\Http\Controllers\TopikBidangIlmuController;
use Illuminate\Support\Facades\Route;

// Publik & API
Route::get('/topik-bidang-ilmu/api', [TopikBidangIlmuController::class, 'publikApi'])
    ->name('topik.api');

Route::get('/topik', [TopikBidangIlmuController::class, 'index'])
    ->name('topik.index');

Route::get('/daftar-ruang', [RuangController::class, 'daftar'])
    ->name('ruang.daftar');

// Guest (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.proses');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.proses');
});

// Authenticated (sudah login)
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Modul Ruang
    Route::get('/', [RuangController::class, 'index'])
        ->can('tambah-ruang')
        ->name('home');

    Route::post('/ruang', [RuangController::class, 'store'])
        ->can('tambah-ruang')
        ->name('ruang.store');

    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/ruang/{ruang}/edit', [RuangController::class, 'edit'])
            ->name('ruang.edit')
            ->can('update', 'ruang');

        Route::put('/ruang/{ruang}', [RuangController::class, 'update'])
            ->name('ruang.update')
            ->can('update', 'ruang');
    });

    Route::delete('/ruang/{ruang}', [RuangController::class, 'destroy'])
        ->name('ruang.destroy')
        ->middleware('role:admin')
        ->can('delete', 'ruang');

    // Modul Topik Bidang Ilmu (Admin & Operator)
    Route::middleware(['role:admin,operator'])->group(function () {
        Route::get('/topik/create', [TopikBidangIlmuController::class, 'create'])
            ->name('topik.create');

        Route::post('/topik', [TopikBidangIlmuController::class, 'store'])
            ->name('topik.store');

        Route::get('/topik/{id}/edit', [TopikBidangIlmuController::class, 'edit'])
            ->name('topik.edit');

        Route::put('/topik/{id}', [TopikBidangIlmuController::class, 'update'])
            ->name('topik.update');
    });

    // Modul Topik Bidang Ilmu (Khusus Admin)
    Route::middleware(['role:admin'])->group(function () {
        Route::delete('/topik/{id}', [TopikBidangIlmuController::class, 'destroy'])
            ->name('topik.destroy');
    });
});