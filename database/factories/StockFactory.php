<?php

namespace Database\Factories;

use App\Models\BatchItem;
use App\Models\Stock;
use App\Models\Storage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Stock>
 */
class StockFactory extends Factory
{
    protected $model = Stock::class;

    public function definition(): array
    {
        return [
            'storage_id' => Storage::factory(),
            'batch_item_id' => BatchItem::factory(),
            'quantity' => fake()->numberBetween(0, 100),
        ];
    }
}
