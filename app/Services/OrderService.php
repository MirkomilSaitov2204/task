<?php

namespace App\Services;

use App\Contracts\OrderServiceInterface;
use App\Contracts\StockAllocatorInterface;
use App\DataTransferObjects\OrderData;
use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Support\Money;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService implements OrderServiceInterface
{
    public function __construct(
        private readonly StockAllocatorInterface $allocator,
    ) {}

    public function place(OrderData $data): Order
    {
        return DB::transaction(function () use ($data): Order {
            $order = Order::create([
                'client_id' => $data->clientId,
                'reference' => $data->reference ?? $this->generateReference(),
                'status' => OrderStatus::Completed,
                'ordered_at' => $data->orderedAt,
                'total_cost' => 0,
                'total_revenue' => 0,
            ]);

            $totalCost = '0.00';
            $totalRevenue = '0.00';

            foreach ($data->lines as $line) {
                $product = Product::findOrFail($line->productId);

                foreach ($this->allocator->consume($product, $line->quantity) as $allocation) {
                    $batchItem = $allocation->batchItem;

                    $order->items()->create([
                        'product_id' => $product->id,
                        'batch_item_id' => $batchItem->id,
                        'quantity' => $allocation->quantity,
                        'purchase_price' => $batchItem->purchase_price,
                        'sale_price' => $batchItem->sale_price,
                    ]);

                    $totalCost = Money::add(
                        $totalCost,
                        Money::multiply((string) $batchItem->purchase_price, $allocation->quantity),
                    );
                    $totalRevenue = Money::add(
                        $totalRevenue,
                        Money::multiply((string) $batchItem->sale_price, $allocation->quantity),
                    );
                }
            }

            $order->update([
                'total_cost' => $totalCost,
                'total_revenue' => $totalRevenue,
            ]);

            return $order->load('items.batchItem.batch', 'items.product', 'client');
        });
    }

    private function generateReference(): string
    {
        return 'ORD-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
    }
}
