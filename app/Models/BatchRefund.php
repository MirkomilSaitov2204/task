<?php

namespace App\Models;

use Database\Factories\BatchRefundFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BatchRefund extends Model
{
    /** @use HasFactory<BatchRefundFactory> */
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'batch_item_id',
        'quantity',
        'amount',
        'reason',
        'refunded_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'amount' => 'decimal:2',
            'refunded_at' => 'datetime',
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function batchItem(): BelongsTo
    {
        return $this->belongsTo(BatchItem::class);
    }
}
