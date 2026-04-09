<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ziluespumas.com.br'],
            [
                'name'              => 'Administrador',
                'password'          => Hash::make('admin123456'),
                'role'              => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }
}