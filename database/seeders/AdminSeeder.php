<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'staff_code' => 'ADM0001',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
        ]);

        Admin::create([
            'staff_code' => 'REV0001',
            'email' => 'reviewer@example.com',
            'password' => Hash::make('password'),
            'role' => 'reviewer',
        ]);
    }
}