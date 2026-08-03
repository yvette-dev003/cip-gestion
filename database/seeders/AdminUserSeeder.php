<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin CIP',
            'email' => 'admin@cip.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin', // si tu as ajouté la colonne role
        ]);
    }
}