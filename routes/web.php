<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\DataMahasiswaController;
use App\Http\Controllers\AuthController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/tes-koneksi', function () {
    try {
        DB::connection()->getPdo();
        return "DB berhasil connect!";
    } catch (\Exception $e) {
        return "DB gagal connect: " . $e->getMessage();
    }
})->withoutMiddleware('web');

Route::get('/daftar-mahasiswa', [DataMahasiswaController::class, 'daftar'])->name('datamahasiswa.daftar');

Route::get('/', [DataMahasiswaController::class, 'index'])->name('home');
Route::post('/datamahasiswa', [DataMahasiswaController::class, 'store'])->name('datamahasiswa.store');

Route::get('/datamahasiswa/{dataMahasiswa}/edit', [DataMahasiswaController::class, 'edit'])->name('datamahasiswa.edit');
Route::put('/datamahasiswa/{dataMahasiswa}', [DataMahasiswaController::class, 'update'])->name('datamahasiswa.update');

Route::delete('/datamahasiswa/{dataMahasiswa}', [DataMahasiswaController::class, 'destroy'])->name('datamahasiswa.destroy');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('datamahasiswa/{dataMahasiswa}/edit', [DataMahasiswaController::class, 'edit'])->name('datamahasiswa.edit');
    Route::put('datamahasiswa/{dataMahasiswa}', [DataMahasiswaController::class, 'update'])->name('datamahasiswa.update');
    Route::delete('datamahasiswa/{dataMahasiswa}', [DataMahasiswaController::class, 'destroy'])->name('datamahasiswa.destroy');
});
