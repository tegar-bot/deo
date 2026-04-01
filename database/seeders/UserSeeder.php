<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin'
        ]);

        // Petugas
        User::create([
            'name' => 'Petugas User',
            'email' => 'petugas@example.com',
            'password' => Hash::make('password123'),
            'role' => 'pengguna'
        ]);

        // Peminjam
        User::create([
            'name' => 'Peminjam User',
            'email' => 'peminjam@example.com',
            'password' => Hash::make('password123'),
            'role' => 'peminjam'
        ]);
    }
}