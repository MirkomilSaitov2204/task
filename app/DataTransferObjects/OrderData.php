<?php

namespace App\DataTransferObjects;

use Carbon\CarbonImmutable;

final readonly class OrderData
{
    /**
     * @param  list<OrderLineData>  $lines
     */
    public function __construct(
        public int $clientId,
        public CarbonImmutable $orderedAt,
        public array $lines,
        public ?string $reference = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            clientId: (int) $data['client_id'],
            orderedAt: isset($data['ordered_at'])
                ? CarbonImmutable::parse($data['ordered_at'])
                : CarbonImmutable::now(),
            lines: array_map(
                static fn (array $line): OrderLineData => OrderLineData::fromArray($line),
                $data['items'],
            ),
            reference: $data['reference'] ?? null,
        );
    }
}
