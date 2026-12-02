
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DataMahasiswaController;
use App\Http\Controllers\RuangController;
use App\Http\Controllers\TopikBidangIlmuController;


// =========================
// PUBLIC ROUTES
// =========================

// Tes koneksi database
Route::get('/tes-koneksi', function () {
    try {
        DB::connection()->getPdo();

        return "DB berhasil connect!";
    } catch (\Exception $e) {
        return "DB gagal connect: " . $e->getMessage();
    }
})->withoutMiddleware('web');


// Daftar mahasiswa
Route::get('/daftar-mahasiswa', [
    DataMahasiswaController::class,
    'daftar'
])->name('datamahasiswa.daftar');


// API Topik Bidang Ilmu
Route::get('/topik-bidang-ilmu/api', [
    TopikBidangIlmuController::class,
    'publikApi'
])->name('topik.api');


// Halaman Topik
Route::get('/topik', [
    TopikBidangIlmuController::class,
    'index'
])->name('topik.index');


// Daftar Ruang
Route::get('/daftar-ruang', [
    RuangController::class,
    'daftar'
])->name('ruang.daftar');


// =========================
// GUEST ROUTES
// Belum login
// =========================

Route::middleware('guest')->group(function () {

    Route::get('/login', [
        AuthController::class,
        'showLogin'
    ])->name('login');

    Route::post('/login', [
        AuthController::class,
        'login'
    ])->name('login.process');


    Route::get('/register', [
        AuthController::class,
        'showRegister'
    ])->name('register');

    Route::post('/register', [
        AuthController::class,
        'register'
    ])->name('register.proses');

});


// =========================
// AUTHENTICATED ROUTES
// Sudah login
// =========================

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [
        AuthController::class,
        'logout'
    ])->name('logout');


    // =========================
    // MODUL DATA MAHASISWA
    // =========================

    Route::get('/', [
        DataMahasiswaController::class,
        'index'
    ])->name('home');

    Route::post('/datamahasiswa', [
        DataMahasiswaController::class,
        'store'
    ])->name('datamahasiswa.store');


    Route::get('/datamahasiswa/{dataMahasiswa}/edit', [
        DataMahasiswaController::class,
        'edit'
    ])->name('datamahasiswa.edit');

    Route::put('/datamahasiswa/{dataMahasiswa}', [
        DataMahasiswaController::class,
        'update'
    ])->name('datamahasiswa.update');

    Route::delete('/datamahasiswa/{dataMahasiswa}', [
        DataMahasiswaController::class,
        'destroy'
    ])->name('datamahasiswa.destroy');


    // =========================
    // MODUL RUANG
    // =========================

    Route::get('/ruang', [
        RuangController::class,
        'index'
    ])->can('tambah-ruang')->name('ruang.index');

    Route::post('/ruang', [
        RuangController::class,
        'store'
    ])->can('tambah-ruang')->name('ruang.store');


    // Admin dan Petugas
    Route::middleware('role:admin,petugas')->group(function () {

        Route::get('/ruang/{ruang}/edit', [
            RuangController::class,
            'edit'
        ])->name('ruang.edit')->can('update', 'ruang');

        Route::put('/ruang/{ruang}', [
            RuangController::class,
            'update'
        ])->name('ruang.update')->can('update', 'ruang');

    });


    // Hanya Admin
    Route::delete('/ruang/{ruang}', [
        RuangController::class,
        'destroy'
    ])->name('ruang.destroy')
      ->middleware('role:admin')
      ->can('delete', 'ruang');


    // =========================
    // MODUL TOPIK BIDANG ILMU
    // Admin dan Operator
    // =========================

    Route::middleware('role:admin,operator')->group(function () {

        Route::get('/topik/create', [
            TopikBidangIlmuController::class,
            'create'
        ])->name('topik.create');

        Route::post('/topik', [
            TopikBidangIlmuController::class,
            'store'
        ])->name('topik.store');

        Route::get('/topik/{id}/edit', [
            TopikBidangIlmuController::class,
            'edit'
        ])->name('topik.edit');

        Route::put('/topik/{id}', [
            TopikBidangIlmuController::class,
            'update'
        ])->name('topik.update');

    });


    // =========================
    // TOPIK - HANYA ADMIN
    // =========================

    Route::middleware('role:admin')->group(function () {

        Route::delete('/topik/{id}', [
            TopikBidangIlmuController::class,
            'destroy'
        ])->name('topik.destroy');

    });

});
