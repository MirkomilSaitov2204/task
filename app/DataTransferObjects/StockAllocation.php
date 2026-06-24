<?php

namespace App\DataTransferObjects;

use App\Models\BatchItem;

final readonly class StockAllocation
{
    public function __construct(
        public BatchItem $batchItem,
        public int $quantity,
    ) {}
}
