<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('111111'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'usernameone@gmail.com'],
            [
                'name' => 'User One',
                'password' => Hash::make('111111'),
                'role' => 'user',
            ]
        );

        User::updateOrCreate(
            ['email' => 'usernametwo@gmail.com'],
            [
                'name' => 'User Two',
                'password' => Hash::make('111111'),
                'role' => 'user',
            ]
        );
    }
}