<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Akun Admin
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
            ]
        );

        // Akun Operator
        User::updateOrCreate(
            ['username' => 'operator'],
            [
                'password' => Hash::make('operator12345'),
                'role' => 'operator',
            ]
        );

        // Akun Petugas
        User::updateOrCreate(
            ['username' => 'petugas'],
            [
                'password' => Hash::make('petugas123'),
                'role' => 'petugas',
            ]
        );
    }
}
