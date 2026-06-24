<?php

namespace App\Services;

use App\Contracts\StockAllocatorInterface;
use App\DataTransferObjects\StockAllocation;
use App\Exceptions\InsufficientStockException;
use App\Models\Product;
use App\Models\Stock;
use Illuminate\Database\Eloquent\Collection;

class StockAllocator implements StockAllocatorInterface
{
    public function consume(Product $product, int $quantity): array
    {
        $remaining = $quantity;
        $allocations = [];

        foreach ($this->availableStock($product, lock: true) as $stock) {
            if ($remaining <= 0) {
                break;
            }

            $take = min($remaining, $stock->quantity);

            $stock->decrement('quantity', $take);
            $allocations[] = new StockAllocation($stock->batchItem, $take);

            $remaining -= $take;
        }

        if ($remaining > 0) {
            throw new InsufficientStockException($product, $quantity, $quantity - $remaining);
        }

        return $allocations;
    }

    public function availableQuantity(Product $product): int
    {
        return (int) $this->availableStock($product, lock: false)->sum('quantity');
    }

    /**
     * @return Collection<int, Stock>
     */
    private function availableStock(Product $product, bool $lock): Collection
    {
        $query = Stock::query()
            ->with('batchItem')
            ->join('batch_items', 'batch_items.id', '=', 'stocks.batch_item_id')
            ->join('batches', 'batches.id', '=', 'batch_items.batch_id')
            ->where('stocks.quantity', '>', 0)
            ->where('batch_items.product_id', $product->id)
            ->orderBy('batches.purchased_at')
            ->orderBy('batch_items.id')
            ->select('stocks.*');

        if ($lock) {
            $query->lockForUpdate();
        }

        return $query->get();
    }
}
