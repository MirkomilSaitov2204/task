<?php

namespace App\DataTransferObjects;

use Carbon\CarbonImmutable;

final readonly class PurchaseData
{
    /**
     * @param  list<PurchaseLineData>  $lines
     */
    public function __construct(
        public int $providerId,
        public int $storageId,
        public CarbonImmutable $purchasedAt,
        public array $lines,
        public ?string $reference = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            providerId: (int) $data['provider_id'],
            storageId: (int) $data['storage_id'],
            purchasedAt: isset($data['purchased_at'])
                ? CarbonImmutable::parse($data['purchased_at'])
                : CarbonImmutable::now(),
            lines: array_map(
                static fn (array $line): PurchaseLineData => PurchaseLineData::fromArray($line),
                $data['items'],
            ),
            reference: $data['reference'] ?? null,
        );
    }
}
