<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Client;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'reference' => 'ORD-'.strtoupper(fake()->unique()->bothify('########')),
            'status' => OrderStatus::Completed,
            'total_cost' => 0,
            'total_revenue' => 0,
            'ordered_at' => now(),
        ];
    }
}
