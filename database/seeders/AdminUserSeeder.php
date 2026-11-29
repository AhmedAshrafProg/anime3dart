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
            ['email' => 'ahmedashrafsayed24@gmail.com'],
            [
                'name' => 'Ahmed Ashraf',
                'password' => Hash::make('artu1234'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
