<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Otomatis izinkan semua aksi (edit, update, hapus) untuk role admin
        Gate::before(function (User $user, string $ability) {
            if ($user->role === 'admin') {
                return true;
            }
        });

        Gate::define('tambah-ruang', function (User $user) {
            return in_array($user->role, ['admin', 'petugas']);
        });
    }
}