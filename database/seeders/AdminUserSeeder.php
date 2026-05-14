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
            'name' => 'Administrator',
            'email' => 'admin@blood.dontations.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(), // Important: verify email so no verification needed
        ]);
    }
}
