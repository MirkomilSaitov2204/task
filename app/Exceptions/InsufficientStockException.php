<?php

namespace App\Exceptions;

use App\Models\Product;

class InsufficientStockException extends DomainException
{
    public function __construct(
        private readonly Product $product,
        private readonly int $requested,
        private readonly int $available,
    ) {
        parent::__construct(sprintf(
            'Not enough stock for "%s": requested %d, only %d available.',
            $product->name,
            $requested,
            $available,
        ));
    }

    /**
     * @return array<string, mixed>
     */
    protected function errorContext(): array
    {
        return [
            'product_id' => $this->product->id,
            'requested' => $this->requested,
            'available' => $this->available,
        ];
    }
}
