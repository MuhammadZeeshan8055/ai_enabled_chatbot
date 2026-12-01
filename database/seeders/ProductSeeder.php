<?php

namespace Database\Seeders;

use App\Models\Products;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Products::query()->delete();

        $now = now();

        Products::insert([
            [
                'name' => 'Laptop',
                'description' => 'A powerful laptop for developers',
                'price' => 999.99,
                'stock' => 10,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Wireless Mouse',
                'description' => 'Ergonomic wireless mouse',
                'price' => 29.99,
                'stock' => 50,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'USB-C Hub',
                'description' => '7-in-1 USB-C hub',
                'price' => 49.50,
                'stock' => 25,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Mechanical Keyboard',
                'description' => 'RGB mechanical keyboard with blue switches',
                'price' => 89.99,
                'stock' => 35,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => '27-inch Monitor',
                'description' => '4K IPS monitor with thin bezels',
                'price' => 349.00,
                'stock' => 15,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Noise Cancelling Headphones',
                'description' => 'Over-ear wireless headphones with ANC',
                'price' => 199.99,
                'stock' => 22,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Webcam HD',
                'description' => '1080p webcam with built-in microphone',
                'price' => 59.99,
                'stock' => 40,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Laptop Stand',
                'description' => 'Aluminum adjustable laptop stand',
                'price' => 39.99,
                'stock' => 60,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'External SSD 1TB',
                'description' => 'Portable USB-C solid state drive',
                'price' => 119.00,
                'stock' => 28,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Smart Watch',
                'description' => 'Fitness tracking smart watch with GPS',
                'price' => 149.50,
                'stock' => 18,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Bluetooth Speaker',
                'description' => 'Portable waterproof Bluetooth speaker',
                'price' => 45.00,
                'stock' => 45,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Phone Charger 65W',
                'description' => 'Fast GaN charger with dual USB-C ports',
                'price' => 34.99,
                'stock' => 70,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Gaming Chair',
                'description' => 'Ergonomic gaming chair with lumbar support',
                'price' => 229.99,
                'stock' => 12,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Desk Lamp',
                'description' => 'LED desk lamp with adjustable brightness',
                'price' => 24.99,
                'stock' => 55,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Wireless Earbuds',
                'description' => 'True wireless earbuds with charging case',
                'price' => 79.99,
                'stock' => 33,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
