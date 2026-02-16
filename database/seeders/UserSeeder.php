<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Cashier user
        User::create([
            'name' => 'Kasir Demo',
            'email' => 'kasir@gmail.com',
            'password' => Hash::make('kasir123'),
            'role' => 'cashier',
            'email_verified_at' => now(),
        ]);

        // Create Marketing user
        User::create([
            'name' => 'Marketing Demo',
            'email' => 'marketing@gmail.com',
            'password' => Hash::make('marketing123'),
            'role' => 'marketing',
            'email_verified_at' => now(),
        ]);
    }
}