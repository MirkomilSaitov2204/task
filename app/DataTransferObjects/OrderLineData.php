<?php

namespace App\DataTransferObjects;

final readonly class OrderLineData
{
    public function __construct(
        public int $productId,
        public int $quantity,
    ) {}

    public static function fromArray(array $line): self
    {
        return new self(
            productId: (int) $line['product_id'],
            quantity: (int) $line['quantity'],
        );
    }
}
