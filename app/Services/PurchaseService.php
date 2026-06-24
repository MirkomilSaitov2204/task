<?php

namespace App\Services;

use App\Contracts\PurchaseServiceInterface;
use App\DataTransferObjects\PurchaseData;
use App\DataTransferObjects\PurchaseLineData;
use App\Exceptions\ProviderMismatchException;
use App\Models\Batch;
use App\Models\Product;
use App\Models\Stock;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PurchaseService implements PurchaseServiceInterface
{
    public function purchase(PurchaseData $data): Batch
    {
        return DB::transaction(function () use ($data): Batch {
            $batch = Batch::create([
                'provider_id' => $data->providerId,
                'storage_id' => $data->storageId,
                'reference' => $data->reference ?? $this->generateReference(),
                'purchased_at' => $data->purchasedAt,
            ]);

            foreach ($data->lines as $line) {
                $product = $this->resolveProduct($line, $data->providerId);

                $batchItem = $batch->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $line->quantity,
                    'purchase_price' => $line->purchasePrice,
                    'sale_price' => $line->salePrice,
                ]);

                Stock::create([
                    'storage_id' => $data->storageId,
                    'batch_item_id' => $batchItem->id,
                    'quantity' => $line->quantity,
                ]);
            }

            return $batch->load('items.product', 'provider', 'storage');
        });
    }

    private function resolveProduct(PurchaseLineData $line, int $providerId): Product
    {
        $product = Product::with('category.parent')->findOrFail($line->productId);

        if ($product->category->resolveProvider()?->id !== $providerId) {
            throw new ProviderMismatchException($product, $providerId);
        }

        return $product;
    }

    private function generateReference(): string
    {
        return 'BATCH-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
    }
}
