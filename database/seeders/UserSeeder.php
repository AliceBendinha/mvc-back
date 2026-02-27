<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
         ['email' => 'admin@farmacia.com'],
         [
            'name' => 'Administrador',
            'password' => Hash::make('password123'),
            'role_id' => 1,
         ]
        );

        User::firstOrCreate(
            ['email' => 'joao@farmacia.com'],
            [
            'name' => 'João Silva',
            'password' => Hash::make('password123'),
            'role_id' => 2,
            ]
        );

        User::firstOrCreate(
            ['email' => 'maria@farmacia.com'],
            [
            'name' => 'Maria Santos',
            'password' => Hash::make('password123'),
            'role_id' => 2,
            ]
        );
    }
}
