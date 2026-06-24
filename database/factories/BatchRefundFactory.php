<?php

namespace Database\Factories;

use App\Models\Batch;
use App\Models\BatchItem;
use App\Models\BatchRefund;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BatchRefund>
 */
class BatchRefundFactory extends Factory
{
    protected $model = BatchRefund::class;

    public function definition(): array
    {
        $quantity = fake()->numberBetween(1, 10);

        return [
            'batch_id' => Batch::factory(),
            'batch_item_id' => BatchItem::factory(),
            'quantity' => $quantity,
            'amount' => fake()->randomFloat(2, 10, 500),
            'reason' => fake()->optional()->sentence(),
            'refunded_at' => now(),
        ];
    }
}
