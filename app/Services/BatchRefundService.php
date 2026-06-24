<?php

namespace App\Services;

use App\Contracts\BatchRefundServiceInterface;
use App\DataTransferObjects\BatchRefundData;
use App\Exceptions\RefundException;
use App\Models\Batch;
use App\Models\BatchItem;
use App\Models\BatchRefund;
use App\Models\Stock;
use App\Support\Money;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BatchRefundService implements BatchRefundServiceInterface
{
    /**
     * @return Collection<int, BatchRefund>
     */
    public function refund(Batch $batch, BatchRefundData $data): Collection
    {
        return DB::transaction(function () use ($batch, $data): Collection {
            $refunds = new Collection;

            foreach ($data->lines as $line) {
                $batchItem = $this->resolveBatchItem($batch, $line->batchItemId);
                $stock = $this->lockStock($batchItem);

                if ($stock === null || $stock->quantity < $line->quantity) {
                    throw RefundException::exceedsAvailable(
                        $line->batchItemId,
                        $line->quantity,
                        $stock?->quantity ?? 0,
                    );
                }

                $stock->decrement('quantity', $line->quantity);

                $refunds->push($batch->refunds()->create([
                    'batch_item_id' => $batchItem->id,
                    'quantity' => $line->quantity,
                    'amount' => Money::multiply((string) $batchItem->purchase_price, $line->quantity),
                    'reason' => $data->reason,
                    'refunded_at' => now(),
                ]));
            }

            return $refunds;
        });
    }

    private function resolveBatchItem(Batch $batch, int $batchItemId): BatchItem
    {
        $batchItem = BatchItem::find($batchItemId);

        if ($batchItem === null || $batchItem->batch_id !== $batch->id) {
            throw RefundException::itemNotInBatch($batchItemId, $batch->id);
        }

        return $batchItem;
    }

    private function lockStock(BatchItem $batchItem): ?Stock
    {
        return Stock::query()
            ->where('batch_item_id', $batchItem->id)
            ->lockForUpdate()
            ->first();
    }
}
