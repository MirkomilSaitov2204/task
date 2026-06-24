<?php

namespace App\DataTransferObjects;

final readonly class PurchaseLineData
{
    public function __construct(
        public int $productId,
        public int $quantity,
        public string $purchasePrice,
        public string $salePrice,
    ) {}

    public static function fromArray(array $line): self
    {
        return new self(
            productId: (int) $line['product_id'],
            quantity: (int) $line['quantity'],
            purchasePrice: (string) $line['purchase_price'],
            salePrice: (string) $line['sale_price'],
        );
    }
}
