<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Buat Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Buat Masyarakat
        User::create([
            'name' => 'Warga Test',
            'email' => 'warga@example.com',
            'password' => Hash::make('password123'),
            'role' => 'masyarakat',
        ]);
    }
}