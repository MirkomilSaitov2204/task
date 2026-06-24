<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesDistributionData;
use Tests\TestCase;

class PurchaseTest extends TestCase
{
    use CreatesDistributionData;
    use RefreshDatabase;

    public function test_it_purchases_products_into_storage_as_a_batch(): void
    {
        $provider = $this->createProvider();
        $storage = $this->createStorage();
        $product = $this->createProduct($provider);

        $response = $this->postJson('/api/purchases', [
            'provider_id' => $provider->id,
            'storage_id' => $storage->id,
            'purchased_at' => '2026-06-01',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 40, 'purchase_price' => 10, 'sale_price' => 15],
            ],
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.provider_id', $provider->id)
            ->assertJsonPath('data.items.0.quantity', 40);

        $this->assertDatabaseHas('batch_items', [
            'product_id' => $product->id,
            'quantity' => 40,
            'purchase_price' => 10,
            'sale_price' => 15,
        ]);

        $this->assertDatabaseHas('stocks', [
            'storage_id' => $storage->id,
            'quantity' => 40,
        ]);
    }

    public function test_it_rejects_a_product_not_supplied_by_the_provider(): void
    {
        $provider = $this->createProvider();
        $otherProvider = $this->createProvider();
        $storage = $this->createStorage();

        $foreignCategory = Category::factory()->create(['provider_id' => $otherProvider->id]);
        $foreignProduct = Product::factory()->create(['category_id' => $foreignCategory->id]);

        $response = $this->postJson('/api/purchases', [
            'provider_id' => $provider->id,
            'storage_id' => $storage->id,
            'items' => [
                ['product_id' => $foreignProduct->id, 'quantity' => 5, 'purchase_price' => 10, 'sale_price' => 15],
            ],
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('context.provider_id', $provider->id);

        $this->assertDatabaseCount('batches', 0);
    }

    public function test_it_validates_the_payload(): void
    {
        $this->postJson('/api/purchases', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['provider_id', 'storage_id', 'items']);
    }

    public function test_it_resolves_provider_through_a_nested_category(): void
    {
        $provider = $this->createProvider();
        $storage = $this->createStorage();

        $root = Category::factory()->create(['provider_id' => $provider->id]);
        $child = Category::factory()->childOf($root)->create();
        $product = Product::factory()->create(['category_id' => $child->id]);

        $this->postJson('/api/purchases', [
            'provider_id' => $provider->id,
            'storage_id' => $storage->id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 12, 'purchase_price' => 8, 'sale_price' => 12],
            ],
        ])->assertCreated();

        $this->assertDatabaseHas('batch_items', ['product_id' => $product->id, 'quantity' => 12]);
    }
}
