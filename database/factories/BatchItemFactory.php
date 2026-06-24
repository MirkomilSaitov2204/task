<?php

namespace Database\Factories;

use App\Models\Batch;
use App\Models\BatchItem;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BatchItem>
 */
class BatchItemFactory extends Factory
{
    protected $model = BatchItem::class;

    public function definition(): array
    {
        $purchasePrice = fake()->randomFloat(2, 5, 200);

        return [
            'batch_id' => Batch::factory(),
            'product_id' => Product::factory(),
            'quantity' => fake()->numberBetween(10, 100),
            'purchase_price' => $purchasePrice,
            'sale_price' => round($purchasePrice * fake()->randomFloat(2, 1.2, 1.6), 2),
        ];
    }
}
