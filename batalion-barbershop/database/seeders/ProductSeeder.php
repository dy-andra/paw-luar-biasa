<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'product_name' => 'Pomade',
                'description' => 'Produk styling rambut.',
                'price' => 35000,
                'stock' => 12,
            ],
            [
                'product_name' => 'Hair Tonic',
                'description' => 'Produk perawatan kulit kepala dan rambut.',
                'price' => 45000,
                'stock' => 8,
            ],
            [
                'product_name' => 'Vitamin Rambut',
                'description' => 'Produk perawatan rambut.',
                'price' => 25000,
                'stock' => 10,
            ],
            [
                'product_name' => 'Minuman',
                'description' => 'Minuman kemasan yang dijual di barbershop.',
                'price' => 5000,
                'stock' => 24,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['product_name' => $product['product_name']],
                [
                    ...$product,
                    'minimum_stock' => 5,
                    'is_active' => true,
                ]
            );
        }
    }
}
