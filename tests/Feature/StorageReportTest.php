<?php

namespace Tests\Feature;

use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesDistributionData;
use Tests\TestCase;

class StorageReportTest extends TestCase
{
    use CreatesDistributionData;
    use RefreshDatabase;

    public function test_it_groups_remaining_quantities_by_purchase_date(): void
    {
        $provider = $this->createProvider();
        $storage = $this->createStorage();
        $product = $this->createProduct($provider);

        $this->purchaseStock($provider, $storage, $product, 30, '12.00', '18.00', CarbonImmutable::parse('2026-06-01'));
        $this->purchaseStock($provider, $storage, $product, 70, '13.00', '19.00', CarbonImmutable::parse('2026-06-10'));

        $response = $this->getJson('/api/reports/storage');

        $response->assertOk()
            ->assertJsonPath('data.total_quantity', 100)
            ->assertJsonPath('data.dates.0.date', '2026-06-01')
            ->assertJsonPath('data.dates.0.total_quantity', 30)
            ->assertJsonPath('data.dates.1.date', '2026-06-10')
            ->assertJsonPath('data.dates.1.total_quantity', 70);
    }

    public function test_it_can_scope_the_report_to_a_single_storage(): void
    {
        $provider = $this->createProvider();
        $storageA = $this->createStorage();
        $storageB = $this->createStorage();
        $product = $this->createProduct($provider);

        $this->purchaseStock($provider, $storageA, $product, 30, '12.00', '18.00');
        $this->purchaseStock($provider, $storageB, $product, 70, '12.00', '18.00');

        $this->getJson("/api/reports/storage/{$storageA->id}")
            ->assertOk()
            ->assertJsonPath('data.storage.id', $storageA->id)
            ->assertJsonPath('data.total_quantity', 30);
    }
}
