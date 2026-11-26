<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DosenController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReferensiBukuController;

Route::get('/dosen/referensi', [ReferensiBukuController::class, 'index'])->name('dosen.referensi');
Route::get('/dosen', [DosenController::class, 'index'])->name('dosen.index');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('role:admin,kaprodi')->group(function () {
        Route::get('/dosen/{dosen}/edit', [DosenController::class, 'edit'])
            ->name('dosen.edit')
            ->can('update', 'dosen'); 
            
        Route::put('/dosen/{dosen}', [DosenController::class, 'update'])
            ->name('dosen.update')
            ->can('update', 'dosen'); 
    });
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dosen/create', [DosenController::class, 'create'])->name('dosen.create');
    Route::post('/dosen', [DosenController::class, 'store'])->name('dosen.store');
    
    Route::delete('/dosen/{dosen}', [DosenController::class, 'destroy'])
        ->name('dosen.destroy')
        ->can('delete', 'dosen');
});