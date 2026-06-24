<?php

namespace App\Exceptions;

class RefundException extends DomainException
{
    /**
     * @param  array<string, mixed>  $context
     */
    public function __construct(string $message, private readonly array $context = [])
    {
        parent::__construct($message);
    }

    public static function itemNotInBatch(int $batchItemId, int $batchId): self
    {
        return new self(
            "Batch item {$batchItemId} does not belong to batch {$batchId}.",
            ['batch_item_id' => $batchItemId, 'batch_id' => $batchId],
        );
    }

    public static function exceedsAvailable(int $batchItemId, int $requested, int $available): self
    {
        return new self(
            "Cannot refund {$requested} units of batch item {$batchItemId}; only {$available} remain in stock.",
            ['batch_item_id' => $batchItemId, 'requested' => $requested, 'available' => $available],
        );
    }

    /**
     * @return array<string, mixed>
     */
    protected function errorContext(): array
    {
        return $this->context;
    }
}
