<?php

// Seeder: mengisi akun admin & contoh user awal beserta rolenya

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@makl.co.id'],
            ['name' => 'Admin MAKL', 'role' => 'admin', 'password' => Hash::make('password')]
        );

        User::updateOrCreate(
            ['email' => 'operator1@makl.co.id'],
            ['name' => 'Operator Produksi 1', 'role' => 'operator', 'password' => Hash::make('password')]
        );

        User::updateOrCreate(
            ['email' => 'supervisor@makl.co.id'],
            ['name' => 'Supervisor Produksi', 'role' => 'supervisor', 'password' => Hash::make('password')]
        );
    }
}
