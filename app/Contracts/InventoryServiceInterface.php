<?php

namespace App\Contracts;

use App\Models\Storage;
use Illuminate\Support\Collection;

interface InventoryServiceInterface
{
    /**
     * @return Collection<int, array{product_id: int, name: string, category: string, price: string, quantity: int}>
     */
    public function availableProducts(): Collection;

    /**
     * @return array<string, mixed>
     */
    public function remainingByDate(?Storage $storage = null): array;
}
