<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Dosen;

class DosenPolicy
{
    public function update(User $user, Dosen $dosen): bool
    {
        return $user->hasRole('admin', 'kaprodi');
    }

    public function delete(User $user, Dosen $dosen): bool
    {
        return $user->hasRole('admin');
    }
}