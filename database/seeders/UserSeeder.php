<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@nongkitiam.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Akun CS
        User::create([
            'name' => 'Customer Service',
            'email' => 'cs@nongkitiam.com',
            'password' => Hash::make('password123'),
            'role' => 'cs',
        ]);
    }
}