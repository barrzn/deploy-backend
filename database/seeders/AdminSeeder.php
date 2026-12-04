<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin2026@gmail.com'],
            [
                'name' => 'Admin UMKM',
                'password' => Hash::make('admin'),
                'phone' => '081234567890',
                'role' => 'admin',
                'is_active' => true,
            ]
        );
    }
}
