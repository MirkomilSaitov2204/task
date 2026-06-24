<?php

namespace App\Services;

use App\Contracts\InventoryServiceInterface;
use App\Models\Stock;
use App\Models\Storage;
use App\Support\Money;
use Illuminate\Support\Collection;

class InventoryService implements InventoryServiceInterface
{
    /**
     * @return Collection<int, array{product_id: int, name: string, category: string, price: string, quantity: int}>
     */
    public function availableProducts(): Collection
    {
        return $this->liveStock()
            ->groupBy(fn (Stock $stock): int => $stock->batchItem->product_id)
            ->map(function (Collection $stocks): array {
                $oldest = $stocks
                    ->sortBy(fn (Stock $stock): string => $stock->batchItem->batch->purchased_at->toDateString())
                    ->first();

                $product = $oldest->batchItem->product;

                return [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'category' => $product->category->name,
                    'price' => Money::normalize((string) $oldest->batchItem->sale_price),
                    'quantity' => (int) $stocks->sum('quantity'),
                ];
            })
            ->sortBy('name')
            ->values();
    }

    /**
     * @return array<string, mixed>
     */
    public function remainingByDate(?Storage $storage = null): array
    {
        $stocks = $this->liveStock($storage);

        $byDate = $stocks
            ->groupBy(fn (Stock $stock): string => $stock->batchItem->batch->purchased_at->toDateString())
            ->map(function (Collection $stocks, string $date): array {
                $products = $stocks
                    ->groupBy(fn (Stock $stock): int => $stock->batchItem->product_id)
                    ->map(fn (Collection $group): array => [
                        'product_id' => $group->first()->batchItem->product_id,
                        'name' => $group->first()->batchItem->product->name,
                        'quantity' => (int) $group->sum('quantity'),
                    ])
                    ->sortBy('name')
                    ->values();

                return [
                    'date' => $date,
                    'total_quantity' => (int) $stocks->sum('quantity'),
                    'products' => $products->all(),
                ];
            })
            ->sortKeys()
            ->values();

        return [
            'storage' => $storage?->only('id', 'name'),
            'total_quantity' => (int) $stocks->sum('quantity'),
            'dates' => $byDate->all(),
        ];
    }

    /**
     * @return Collection<int, Stock>
     */
    private function liveStock(?Storage $storage = null): Collection
    {
        return Stock::query()
            ->with(['batchItem.product.category', 'batchItem.batch'])
            ->where('quantity', '>', 0)
            ->when($storage, fn ($query) => $query->where('storage_id', $storage->id))
            ->get();
    }
}
