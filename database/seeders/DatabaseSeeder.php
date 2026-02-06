<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'st5admin@st5.com',
            'password' => Hash::make('st5@123'),
            'email_verified_at' => now(),
        ]);

        Product::create([
            'name' => 'Laptop',
            'description' => 'A powerful laptop for work and gaming.',
            'price' => 999.99,
            'stock' => 10,
            'image' => null, // No image for seeded products
            'status' => 'ACTIVE'
        ]);

        Product::create([
            'name' => 'Mouse',
            'description' => 'Wireless mouse.',
            'price' => 29.99,
            'stock' => 50,
            'image' => null,
            'status' => 'ACTIVE'
        ]);

        Product::create([
            'name' => 'Keyboard',
            'description' => 'Mechanical keyboard.',
            'price' => 79.99,
            'stock' => 20,
            'image' => null,
            'status' => 'ACTIVE'
        ]);
    }
}
