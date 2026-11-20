<?php

use App\Models\User;
use Illuminate\Support\Facades\Gate;

public function boot(): void
{
    Gate::define('manage-dosen', fn (User $user) => $user->hasRole('admin'));
}