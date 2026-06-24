<?php

namespace App\Http\Resources;

use App\Models\BatchRefund;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin BatchRefund
 */
class BatchRefundResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'batch_id' => $this->batch_id,
            'batch_item_id' => $this->batch_item_id,
            'quantity' => $this->quantity,
            'amount' => $this->amount,
            'reason' => $this->reason,
            'refunded_at' => $this->refunded_at->toIso8601String(),
        ];
    }
}
