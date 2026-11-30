<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'POS Admin',
            'email'    => 'admin@pos.test',
            'password' => Hash::make('password123'),
        ]);

        Customer::create([
            'name'    => 'Juan Dela Cruz',
            'email'   => 'juan@example.com',
            'phone'   => '09171234567',
            'address' => 'Sampaloc, Manila',
        ]);

        Customer::create([
            'name'    => 'Maria Clara Santos',
            'email'   => 'maria@example.com',
            'phone'   => '09187654321',
            'address' => 'Quezon City, Metro Manila',
        ]);
    }
}