<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat Akun Admin
        User::create([
            'name' => 'Admin Ganteng',
            'email' => 'admin@example.com',
            'role' => 'admin', // Perhatikan ini
            'password' => Hash::make('password'),
        ]);

        // Buat Akun User Biasa
        User::create([
            'name' => 'User Biasa',
            'email' => 'user@example.com',
            'role' => 'user', // Perhatikan ini
            'password' => Hash::make('password'),
        ]);
    }
}