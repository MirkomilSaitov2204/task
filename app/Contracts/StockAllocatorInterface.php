<?php

namespace App\Contracts;

use App\DataTransferObjects\StockAllocation;
use App\Exceptions\InsufficientStockException;
use App\Models\Product;

interface StockAllocatorInterface
{
    /**
     * @return list<StockAllocation>
     *
     * @throws InsufficientStockException
     */
    public function consume(Product $product, int $quantity): array;

    public function availableQuantity(Product $product): int;
}
