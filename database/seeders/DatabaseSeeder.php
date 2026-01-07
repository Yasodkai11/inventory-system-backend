<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        // Create Staff User
        User::create([
            'name' => 'Staff User',
            'email' => 'staff@example.com',
            'password' => Hash::make('password123'),
            'role' => 'staff',
            'status' => 'active',
        ]);

        // Create Categories
        $categories = [
            ['name' => 'Electronics', 'description' => 'Electronic items and gadgets'],
            ['name' => 'Clothing', 'description' => 'Apparel and fashion items'],
            ['name' => 'Food & Beverages', 'description' => 'Food and drink items'],
            ['name' => 'Books', 'description' => 'Books and magazines'],
            ['name' => 'Home & Garden', 'description' => 'Home improvement and garden supplies'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Products
        $products = [
            [
                'name' => 'Laptop HP ProBook',
                'description' => 'High performance laptop',
                'price' => 50000.00,
                'quantity' => 15,
                'low_stock_threshold' => 5,
                'category_id' => 1,
                'status' => 'active',
            ],
            [
                'name' => 'Wireless Mouse',
                'description' => 'Ergonomic wireless mouse',
                'price' => 1500.00,
                'quantity' => 50,
                'low_stock_threshold' => 10,
                'category_id' => 1,
                'status' => 'active',
            ],
            [
                'name' => 'T-Shirt (Large)',
                'description' => 'Cotton t-shirt',
                'price' => 800.00,
                'quantity' => 100,
                'low_stock_threshold' => 20,
                'category_id' => 2,
                'status' => 'active',
            ],
            [
                'name' => 'Jeans (Medium)',
                'description' => 'Blue denim jeans',
                'price' => 2500.00,
                'quantity' => 3,
                'low_stock_threshold' => 5,
                'category_id' => 2,
                'status' => 'active',
            ],
            [
                'name' => 'Coffee Beans (1kg)',
                'description' => 'Premium Arabica beans',
                'price' => 1200.00,
                'quantity' => 30,
                'low_stock_threshold' => 10,
                'category_id' => 3,
                'status' => 'active',
            ],
            [
                'name' => 'Harry Potter Book Set',
                'description' => 'Complete series',
                'price' => 5000.00,
                'quantity' => 8,
                'low_stock_threshold' => 3,
                'category_id' => 4,
                'status' => 'active',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('Database seeded successfully!');
    }
}