<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@bookify.com',
            'phone' => '+1234567890',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create sample seller users with seller profiles
        $seller1 = User::create([
            'name' => 'John Doe',
            'email' => 'seller1@bookify.com',
            'phone' => '+1234567891',
            'password' => Hash::make('password'),
            'role' => 'seller',
        ]);

        $seller1->seller()->create([
            'business_name' => 'Classic Books Store',
            'description' => 'We specialize in classic literature and hardcover collections.',
            'status' => 'active',
        ]);

        $seller2 = User::create([
            'name' => 'Jane Smith',
            'email' => 'seller2@bookify.com',
            'phone' => '+1234567892',
            'password' => Hash::make('password'),
            'role' => 'seller',
        ]);

        $seller2->seller()->create([
            'business_name' => 'Tech Books Hub',
            'description' => 'Your source for the latest technology and programming books.',
            'status' => 'active',
        ]);

        $seller3 = User::create([
            'name' => 'Mike Johnson',
            'email' => 'seller3@bookify.com',
            'phone' => '+1234567893',
            'password' => Hash::make('password'),
            'role' => 'seller',
        ]);

        $seller3->seller()->create([
            'business_name' => 'Educational Books',
            'description' => 'Textbooks and educational materials for all ages.',
            'status' => 'active',
        ]);

        // Create sample buyer
        User::create([
            'name' => 'Test Buyer',
            'email' => 'buyer@bookify.com',
            'phone' => '+1234567894',
            'password' => Hash::make('password'),
            'role' => 'buyer',
        ]);
    }
}
