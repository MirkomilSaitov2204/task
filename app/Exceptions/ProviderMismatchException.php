<?php

namespace App\Exceptions;

use App\Models\Product;

class ProviderMismatchException extends DomainException
{
    public function __construct(
        private readonly Product $product,
        private readonly int $providerId,
    ) {
        parent::__construct(sprintf(
            'Product "%s" is not supplied by provider %d.',
            $product->name,
            $providerId,
        ));
    }

    /**
     * @return array<string, mixed>
     */
    protected function errorContext(): array
    {
        return [
            'product_id' => $this->product->id,
            'provider_id' => $this->providerId,
        ];
    }
}
