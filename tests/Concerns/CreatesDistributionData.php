<?php

namespace Tests\Concerns;

use App\Contracts\PurchaseServiceInterface;
use App\DataTransferObjects\PurchaseData;
use App\DataTransferObjects\PurchaseLineData;
use App\Models\Batch;
use App\Models\Category;
use App\Models\Product;
use App\Models\Provider;
use App\Models\Storage;
use Carbon\CarbonImmutable;

trait CreatesDistributionData
{
    protected function createProvider(): Provider
    {
        return Provider::factory()->create();
    }

    protected function createProduct(Provider $provider): Product
    {
        $root = Category::factory()->create(['provider_id' => $provider->id]);

        return Product::factory()->create(['category_id' => $root->id]);
    }

    protected function createStorage(): Storage
    {
        return Storage::factory()->create();
    }

    protected function purchaseStock(
        Provider $provider,
        Storage $storage,
        Product $product,
        int $quantity,
        string $purchasePrice,
        string $salePrice,
        ?CarbonImmutable $purchasedAt = null,
    ): Batch {
        return app(PurchaseServiceInterface::class)->purchase(new PurchaseData(
            providerId: $provider->id,
            storageId: $storage->id,
            purchasedAt: $purchasedAt ?? CarbonImmutable::now(),
            lines: [
                new PurchaseLineData($product->id, $quantity, $purchasePrice, $salePrice),
            ],
        ));
    }
}
