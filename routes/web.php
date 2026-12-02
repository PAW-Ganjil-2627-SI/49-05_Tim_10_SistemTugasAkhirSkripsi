<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TopikBidangIlmuController;
use App\Http\Controllers\AuthController;

// API
Route::get('/topik-bidang-ilmu/api', [TopikBidangIlmuController::class, 'publikApi']);

// Publik
Route::get('/topik', [TopikBidangIlmuController::class, 'index'])
    ->name('topik.index');

// Guest
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

// User yang sudah login
Route::middleware(['auth'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Admin dan Operator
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

    // Khusus admin
    Route::middleware(['role:admin'])->group(function () {

        Route::delete('/topik/{id}', [TopikBidangIlmuController::class, 'destroy'])
            ->name('topik.destroy');

    });
});
