<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Siapkan daftar data
        $products = [
            [
                'name' => 'Beras Premium 5 Kg',
                'description' => 'Beras putih pulen kualitas premium tanpa pemutih.',
                'price' => 75000,
                'stock' => 20
            ],
            [
                'name' => 'Minyak Goreng 2 Liter',
                'description' => 'Minyak goreng kelapa sawit kemasan pouch.',
                'price' => 34000,
                'stock' => 15
            ],
            [
                'name' => 'Gula Pasir 1 Kg',
                'description' => 'Gula tebu asli berwarna putih bersih.',
                'price' => 16000,
                'stock' => 30
            ],
            [
                'name' => 'Mie Instan Goreng',
                'description' => 'Mie instan goreng rasa original lengkap dengan bumbu.',
                'price' => 3000,
                'stock' => 100
            ],
            [
                'name' => 'Kopi Bubuk Hitam 165g',
                'description' => 'Kopi bubuk murni dengan aroma yang kuat dan nikmat.',
                'price' => 15000,
                'stock' => 25
            ]
        ];

        // 2. Tambahkan kolom created_at dan updated_at secara dinamis ke semua data
        $timestamp = now();
        $productsWithTimestamps = array_map(function ($product) use ($timestamp) {
            $product['created_at'] = $timestamp;
            $product['updated_at'] = $timestamp;
            return $product;
        }, $products);

        // 3. Eksekusi Bulk Insert (Hanya memakan 1 Query ke Database)
        Product::insert($productsWithTimestamps);
    }
}