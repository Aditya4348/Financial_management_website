<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUser extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Thismin',
            'email' => 'admin@gmail.com',
            'password' => 'admin123',
            'role' => 'Admin',
        ]);

        User::create([
            'name' => 'Thisers',
            'email' => 'user@gmail.com',
            'password' => 'user123',
            'role' => 'User',
        ]);
    }
}
