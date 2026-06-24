<?php

namespace App\Http\Resources;

use App\Models\OrderItem;
use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin OrderItem
 */
class OrderItemResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'product' => $this->whenLoaded('product', fn () => $this->product->name),
            'batch_item_id' => $this->batch_item_id,
            'batch_reference' => $this->whenLoaded('batchItem', fn () => $this->batchItem->batch->reference),
            'quantity' => $this->quantity,
            'purchase_price' => $this->purchase_price,
            'sale_price' => $this->sale_price,
            'line_revenue' => Money::multiply((string) $this->sale_price, $this->quantity),
        ];
    }
}
