<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@philhealth.local'],
            [
                'name' => 'admin',
                'password' => Hash::make('Admin123!'),
                'is_active' => true,
            ]
        );
    }
}