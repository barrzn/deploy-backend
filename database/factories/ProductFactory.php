<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $supplyMode = fake()->randomElement([
            'ready_stock',
            'pre_order',
        ]);

        $name = fake()->unique()->words(2, true);

        return [
            'name' => $name,
            'slug' => fake()->unique()->slug(),
            'description' => fake()->sentence(),

            'price' => fake()->randomFloat(2, 15000, 100000),
            'unit' => 'pack',

            'supply_mode' => $supplyMode,
            'storage_type' => fake()->randomElement([
                'frozen',
                'chilled',
            ]),

            'stock_quantity' => $supplyMode === 'ready_stock'
                ? fake()->numberBetween(10, 100)
                : null,

            'min_order_qty' => 1,

            'preparation_time_minutes' => $supplyMode === 'ready_stock'
                ? fake()->numberBetween(5, 30)
                : null,

            'preorder_lead_time_hours' => $supplyMode === 'pre_order'
                ? fake()->numberBetween(12, 48)
                : null,

            'image' => null,
            'is_available' => true,
            'is_active' => true,
        ];
    }
}
