<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
    ['email' => 'admin@borcelle.com'],
    [
        'name' => 'Administrator',
        'username' => 'admin',
        'fullname' => 'Administrator',
        'password' => Hash::make('admin123'),
        'role' => 'admin',
        ]
    );

        User::updateOrCreate(
            ['email' => 'kasir@borcelle.com'],
            [
                'name' => 'Kasir',
                'username' => 'kasir',
                'fullname' => 'Kasir Borcelle',
                'password' => Hash::make('kasir123'),
                'role' => 'kasir',
            ]
        );
    }
}