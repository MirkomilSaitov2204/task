<?php

namespace App\Http\Resources;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Order
 */
class OrderResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reference' => $this->reference,
            'client_id' => $this->client_id,
            'client' => $this->whenLoaded('client', fn () => $this->client->name),
            'status' => $this->status->value,
            'total_cost' => $this->total_cost,
            'total_revenue' => $this->total_revenue,
            'profit' => $this->profit(),
            'ordered_at' => $this->ordered_at->toIso8601String(),
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
