<?php

namespace Database\Factories;

use App\Models\BatchItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderItem>
 */
class OrderItemFactory extends Factory
{
    protected $model = OrderItem::class;

    public function definition(): array
    {
        $purchasePrice = fake()->randomFloat(2, 5, 200);

        return [
            'order_id' => Order::factory(),
            'product_id' => Product::factory(),
            'batch_item_id' => BatchItem::factory(),
            'quantity' => fake()->numberBetween(1, 20),
            'purchase_price' => $purchasePrice,
            'sale_price' => round($purchasePrice * 1.3, 2),
        ];
    }
}
