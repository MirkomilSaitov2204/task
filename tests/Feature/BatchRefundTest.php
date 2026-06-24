<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesDistributionData;
use Tests\TestCase;

class BatchRefundTest extends TestCase
{
    use CreatesDistributionData;
    use RefreshDatabase;

    public function test_it_refunds_part_of_a_batch_and_reduces_stock(): void
    {
        $provider = $this->createProvider();
        $storage = $this->createStorage();
        $product = $this->createProduct($provider);

        $batch = $this->purchaseStock($provider, $storage, $product, 40, '10.00', '15.00');
        $batchItem = $batch->items()->first();

        $response = $this->postJson("/api/batches/{$batch->id}/refunds", [
            'reason' => 'damaged in transit',
            'items' => [
                ['batch_item_id' => $batchItem->id, 'quantity' => 15],
            ],
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.0.quantity', 15)
            ->assertJsonPath('data.0.amount', '150.00');

        $this->assertSame(25, (int) $batchItem->fresh()->stock->quantity);
        $this->assertDatabaseHas('batch_refunds', [
            'batch_id' => $batch->id,
            'quantity' => 15,
            'reason' => 'damaged in transit',
        ]);
    }

    public function test_it_cannot_refund_more_than_is_in_stock(): void
    {
        $provider = $this->createProvider();
        $storage = $this->createStorage();
        $product = $this->createProduct($provider);

        $batch = $this->purchaseStock($provider, $storage, $product, 40, '10.00', '15.00');
        $batchItem = $batch->items()->first();

        $this->postJson("/api/batches/{$batch->id}/refunds", [
            'items' => [
                ['batch_item_id' => $batchItem->id, 'quantity' => 99],
            ],
        ])->assertStatus(422)->assertJsonPath('context.available', 40);

        $this->assertSame(40, (int) $batchItem->fresh()->stock->quantity);
        $this->assertDatabaseCount('batch_refunds', 0);
    }

    public function test_it_rejects_a_batch_item_from_another_batch(): void
    {
        $provider = $this->createProvider();
        $storage = $this->createStorage();
        $product = $this->createProduct($provider);

        $batch = $this->purchaseStock($provider, $storage, $product, 40, '10.00', '15.00');
        $otherBatch = $this->purchaseStock($provider, $storage, $product, 40, '10.00', '15.00');
        $foreignItem = $otherBatch->items()->first();

        $this->postJson("/api/batches/{$batch->id}/refunds", [
            'items' => [
                ['batch_item_id' => $foreignItem->id, 'quantity' => 1],
            ],
        ])->assertStatus(422);

        $this->assertDatabaseCount('batch_refunds', 0);
    }
}
