<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@demo.com'],
            ['name' => 'Administrador', 'password' => 'Admin1234', 'role' => 'admin']);
        User::updateOrCreate(['email' => 'user@demo.com'],
            ['name' => 'Usuario', 'password' => 'User1234', 'role' => 'user']);
    }
}
