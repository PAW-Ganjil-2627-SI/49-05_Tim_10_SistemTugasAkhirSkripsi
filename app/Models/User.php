<?php

namespace App\Models;

<<<<<<< HEAD
// use Illuminate\Contracts\Auth\MustVerifyEmail;
=======
>>>>>>> origin/main
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
<<<<<<< HEAD
        'username',
=======
        'name',
        'username',
        'email',
>>>>>>> origin/main
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

<<<<<<< HEAD
    // Pengecekan role
    public function hasRole(...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

=======
>>>>>>> origin/main
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
<<<<<<< HEAD
}
=======

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }
}
>>>>>>> origin/main
