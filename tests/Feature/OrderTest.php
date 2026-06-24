<?php

namespace Tests\Feature;

use App\Models\Client;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesDistributionData;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use CreatesDistributionData;
    use RefreshDatabase;

    public function test_it_assigns_batches_oldest_first_and_computes_totals(): void
    {
        $provider = $this->createProvider();
        $storage = $this->createStorage();
        $product = $this->createProduct($provider);
        $client = Client::factory()->create();

        $this->purchaseStock($provider, $storage, $product, 100, '12.00', '18.00', CarbonImmutable::parse('2026-06-01'));
        $this->purchaseStock($provider, $storage, $product, 100, '13.00', '19.00', CarbonImmutable::parse('2026-06-10'));

        $response = $this->postJson('/api/orders', [
            'client_id' => $client->id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 120],
            ],
        ]);

        $response->assertCreated()
            ->assertJsonCount(2, 'data.items')
            ->assertJsonPath('data.items.0.quantity', 100)
            ->assertJsonPath('data.items.0.purchase_price', '12.00')
            ->assertJsonPath('data.items.1.quantity', 20)
            ->assertJsonPath('data.items.1.purchase_price', '13.00')
            ->assertJsonPath('data.total_cost', '1460.00')
            ->assertJsonPath('data.total_revenue', '2180.00')
            ->assertJsonPath('data.profit', '720.00');

        $this->assertSame(0, (int) $product->batchItems()->oldest()->first()->stock->quantity);
    }

    public function test_it_fails_when_there_is_not_enough_stock(): void
    {
        $provider = $this->createProvider();
        $storage = $this->createStorage();
        $product = $this->createProduct($provider);
        $client = Client::factory()->create();

        $this->purchaseStock($provider, $storage, $product, 10, '12.00', '18.00');

        $response = $this->postJson('/api/orders', [
            'client_id' => $client->id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 50],
            ],
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('context.available', 10)
            ->assertJsonPath('context.requested', 50);

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(10, (int) $product->batchItems()->first()->stock->quantity);
    }

    public function test_it_validates_the_payload(): void
    {
        $this->postJson('/api/orders', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['client_id', 'items']);
    }
}
