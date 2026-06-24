<?php

namespace Tests\Feature;

use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesDistributionData;
use Tests\TestCase;

class BatchProfitTest extends TestCase
{
    use CreatesDistributionData;
    use RefreshDatabase;

    public function test_it_reports_realised_profit_and_refunds_for_a_batch(): void
    {
        $provider = $this->createProvider();
        $storage = $this->createStorage();
        $product = $this->createProduct($provider);
        $client = Client::factory()->create();

        $batch = $this->purchaseStock($provider, $storage, $product, 100, '10.00', '16.00');
        $batchItem = $batch->items()->first();

        $this->postJson('/api/orders', [
            'client_id' => $client->id,
            'items' => [['product_id' => $product->id, 'quantity' => 40]],
        ])->assertCreated();

        $this->postJson("/api/batches/{$batch->id}/refunds", [
            'items' => [['batch_item_id' => $batchItem->id, 'quantity' => 10]],
        ])->assertCreated();

        $response = $this->getJson("/api/batches/{$batch->id}/profit");

        $response->assertOk()
            ->assertJsonPath('data.purchase_cost', '1000.00')
            ->assertJsonPath('data.refunded_amount', '100.00')
            ->assertJsonPath('data.net_purchase_cost', '900.00')
            ->assertJsonPath('data.units_sold', 40)
            ->assertJsonPath('data.revenue', '640.00')
            ->assertJsonPath('data.cost_of_goods_sold', '400.00')
            ->assertJsonPath('data.profit', '240.00');
    }
}
