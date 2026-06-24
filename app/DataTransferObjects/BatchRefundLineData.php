<?php

namespace App\DataTransferObjects;

final readonly class BatchRefundLineData
{
    public function __construct(
        public int $batchItemId,
        public int $quantity,
    ) {}

    public static function fromArray(array $line): self
    {
        return new self(
            batchItemId: (int) $line['batch_item_id'],
            quantity: (int) $line['quantity'],
        );
    }
}
