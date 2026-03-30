<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample data with specific values
        $products = [
            [
                'name'        => 'Laptop Pro X1',
                'description' => 'Laptop high-performance dengan prosesor terbaru untuk produktivitas maksimal.',
                'price'       => 15000000,
                'stock'       => 25,
                'category'    => 'electronics',
                'is_active'   => true,
            ],
            [
                'name'        => 'Sepatu Running Sport',
                'description' => 'Sepatu lari ringan dengan teknologi bantalan udara.',
                'price'       => 750000,
                'stock'       => 100,
                'category'    => 'sports',
                'is_active'   => true,
            ],
            [
                'name'        => 'Buku Laravel Mastery',
                'description' => 'Panduan lengkap membangun aplikasi web modern dengan Laravel.',
                'price'       => 180000,
                'stock'       => 50,
                'category'    => 'books',
                'is_active'   => true,
            ],
            [
                'name'        => 'Kursi Ergonomis Office',
                'description' => 'Kursi kantor ergonomis untuk kenyamanan bekerja seharian.',
                'price'       => 3500000,
                'stock'       => 10,
                'category'    => 'furniture',
                'is_active'   => true,
            ],
            [
                'name'        => 'Kaos Polo Premium',
                'description' => 'Kaos polo bahan cotton combed 30s berkualitas tinggi.',
                'price'       => 250000,
                'stock'       => 200,
                'category'    => 'fashion',
                'is_active'   => false,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Generate additional random products
        Product::factory(20)->create();
    }
}
