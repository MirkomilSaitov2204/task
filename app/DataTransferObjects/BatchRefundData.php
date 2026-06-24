<?php

namespace App\DataTransferObjects;

final readonly class BatchRefundData
{
    /**
     * @param  list<BatchRefundLineData>  $lines
     */
    public function __construct(
        public int $batchId,
        public array $lines,
        public ?string $reason = null,
    ) {}

    public static function fromArray(int $batchId, array $data): self
    {
        return new self(
            batchId: $batchId,
            lines: array_map(
                static fn (array $line): BatchRefundLineData => BatchRefundLineData::fromArray($line),
                $data['items'],
            ),
            reason: $data['reason'] ?? null,
        );
    }
}
