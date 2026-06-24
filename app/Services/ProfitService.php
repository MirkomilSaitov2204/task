<?php

namespace App\Services;

use App\Contracts\ProfitServiceInterface;
use App\Models\Batch;
use App\Models\OrderItem;
use App\Support\Money;
use Illuminate\Support\Collection;

class ProfitService implements ProfitServiceInterface
{
    /**
     * @return array<string, mixed>
     */
    public function forBatch(Batch $batch): array
    {
        $batch->loadMissing('items', 'refunds');

        $itemIds = $batch->items->pluck('id');

        $purchaseCost = '0.00';
        foreach ($batch->items as $item) {
            $purchaseCost = Money::add(
                $purchaseCost,
                Money::multiply((string) $item->purchase_price, $item->quantity),
            );
        }

        $refundedAmount = '0.00';
        foreach ($batch->refunds as $refund) {
            $refundedAmount = Money::add($refundedAmount, (string) $refund->amount);
        }

        /** @var Collection<int, OrderItem> $soldItems */
        $soldItems = OrderItem::query()
            ->whereIn('batch_item_id', $itemIds)
            ->get();

        $revenue = '0.00';
        $costOfGoodsSold = '0.00';
        $unitsSold = 0;

        foreach ($soldItems as $sold) {
            $revenue = Money::add($revenue, Money::multiply((string) $sold->sale_price, $sold->quantity));
            $costOfGoodsSold = Money::add($costOfGoodsSold, Money::multiply((string) $sold->purchase_price, $sold->quantity));
            $unitsSold += $sold->quantity;
        }

        return [
            'batch_id' => $batch->id,
            'reference' => $batch->reference,
            'purchase_cost' => $purchaseCost,
            'refunded_amount' => Money::normalize($refundedAmount),
            'net_purchase_cost' => Money::sub($purchaseCost, $refundedAmount),
            'units_sold' => $unitsSold,
            'revenue' => $revenue,
            'cost_of_goods_sold' => $costOfGoodsSold,
            'profit' => Money::sub($revenue, $costOfGoodsSold),
        ];
    }
}
