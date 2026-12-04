<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Abon',
                'slug' => 'abon',
                'description' => 'Abon makanan khas UMKM.',
                'price' => 35000,
                'unit' => 'pack',
                'supply_mode' => 'ready_stock',
                'storage_type' => 'frozen',
                'stock_quantity' => 50,
                'min_order_qty' => 1,
                'is_available' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Gelantin',
                'slug' => 'gelantin',
                'description' => 'Produk gelantin UMKM.',
                'price' => 30000,
                'unit' => 'pack',
                'supply_mode' => 'pre_order',
                'storage_type' => 'frozen',
                'stock_quantity' => null,
                'min_order_qty' => 1,
                'is_available' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Tahu Bakso',
                'slug' => 'tahu-bakso',
                'description' => 'Tahu bakso siap dinikmati.',
                'price' => 25000,
                'unit' => 'pack',
                'supply_mode' => 'ready_stock',
                'storage_type' => 'chilled',
                'stock_quantity' => 30,
                'min_order_qty' => 1,
                'is_available' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Bakso',
                'slug' => 'bakso',
                'description' => 'Bakso olahan UMKM.',
                'price' => 30000,
                'unit' => 'pack',
                'supply_mode' => 'ready_stock',
                'storage_type' => 'frozen',
                'stock_quantity' => 40,
                'min_order_qty' => 1,
                'is_available' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Kerni',
                'slug' => 'kerni',
                'description' => 'Kerni olahan UMKM.',
                'price' => 28000,
                'unit' => 'pack',
                'supply_mode' => 'pre_order',
                'storage_type' => 'chilled',
                'stock_quantity' => null,
                'min_order_qty' => 1,
                'is_available' => true,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['slug' => $product['slug']],
                $product
            );
        }
    }
}
