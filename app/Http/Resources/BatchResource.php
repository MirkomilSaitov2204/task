<?php

namespace App\Http\Resources;

use App\Models\Batch;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Batch
 */
class BatchResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reference' => $this->reference,
            'provider_id' => $this->provider_id,
            'provider' => $this->whenLoaded('provider', fn () => $this->provider->name),
            'storage_id' => $this->storage_id,
            'storage' => $this->whenLoaded('storage', fn () => $this->storage->name),
            'purchased_at' => $this->purchased_at->toDateString(),
            'items' => BatchItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
