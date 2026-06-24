<?php

namespace Tests\Feature;

use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesDistributionData;
use Tests\TestCase;

class ProductAvailabilityTest extends TestCase
{
    use CreatesDistributionData;
    use RefreshDatabase;

    public function test_it_lists_available_products_with_fifo_price_and_quantity(): void
    {
        $provider = $this->createProvider();
        $storage = $this->createStorage();
        $product = $this->createProduct($provider);

        $this->purchaseStock($provider, $storage, $product, 100, '12.00', '18.00', CarbonImmutable::parse('2026-06-01'));
        $this->purchaseStock($provider, $storage, $product, 50, '13.00', '19.00', CarbonImmutable::parse('2026-06-10'));

        $response = $this->getJson('/api/products/available');

        $response->assertOk()
            ->assertJsonPath('data.0.product_id', $product->id)
            ->assertJsonPath('data.0.category', $product->category->name)
            ->assertJsonPath('data.0.price', '18.00')
            ->assertJsonPath('data.0.quantity', 150);
    }

    public function test_it_hides_products_with_no_stock_left(): void
    {
        $provider = $this->createProvider();
        $storage = $this->createStorage();
        $product = $this->createProduct($provider);

        $batch = $this->purchaseStock($provider, $storage, $product, 10, '12.00', '18.00');
        $batch->items()->first()->stock->update(['quantity' => 0]);

        $this->getJson('/api/products/available')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }
}
