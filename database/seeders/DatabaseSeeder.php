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
            'name' => 'Admin Soto',
            'email' => 'admin@soto.com',
            'password' => Hash::make('password'), // passwordnya: password
            'role' => 'admin',
        ]);

        // Buat Akun Kasir
        User::create([
            'name' => 'Kasir Rombong',
            'email' => 'kasir@soto.com',
            'password' => Hash::make('password'), // passwordnya: password
            'role' => 'kasir',
        ]);
    }
}