<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['user_code' => 'USR0001', 'email' => 'user1@example.com'],
            ['user_code' => 'USR0002', 'email' => 'user2@example.com'],
            ['user_code' => 'USR0003', 'email' => 'user3@example.com'],
        ];

        foreach ($users as $user) {
            User::create([
                'user_code' => $user['user_code'],
                'email' => $user['email'],
                'password' => Hash::make('password'),
            ]);
        }
    }
}