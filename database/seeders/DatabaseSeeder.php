<?php

namespace Database\Seeders;

use App\Contracts\PurchaseServiceInterface;
use App\DataTransferObjects\PurchaseData;
use App\DataTransferObjects\PurchaseLineData;
use App\Models\Category;
use App\Models\Client;
use App\Models\Product;
use App\Models\Provider;
use App\Models\Storage;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(PurchaseServiceInterface $purchases): void
    {
        $provider = Provider::factory()->create(['name' => 'Ahmad Tea Ltd']);

        $root = Category::factory()->create([
            'name' => 'Ahmad Tea',
            'provider_id' => $provider->id,
        ]);

        $black = Category::factory()->childOf($root)->create(['name' => 'Black Tea']);
        $green = Category::factory()->childOf($root)->create(['name' => 'Green Tea']);

        $earlGrey = Product::factory()->create(['category_id' => $black->id, 'name' => 'Earl Grey 100g']);
        $english = Product::factory()->create(['category_id' => $black->id, 'name' => 'English Breakfast 100g']);
        $sencha = Product::factory()->create(['category_id' => $green->id, 'name' => 'Sencha 100g']);

        $storage = Storage::factory()->create(['name' => 'Central Warehouse']);

        Client::factory()->create(['name' => 'Corner Shop LLC']);

        $purchases->purchase(new PurchaseData(
            providerId: $provider->id,
            storageId: $storage->id,
            purchasedAt: now()->subDays(10)->toImmutable(),
            reference: 'BATCH-OPENING-01',
            lines: [
                new PurchaseLineData($earlGrey->id, 100, '12.00', '18.00'),
                new PurchaseLineData($english->id, 80, '11.00', '17.00'),
            ],
        ));

        $purchases->purchase(new PurchaseData(
            providerId: $provider->id,
            storageId: $storage->id,
            purchasedAt: now()->subDays(3)->toImmutable(),
            reference: 'BATCH-OPENING-02',
            lines: [
                new PurchaseLineData($earlGrey->id, 50, '13.00', '19.00'),
                new PurchaseLineData($sencha->id, 60, '14.00', '21.00'),
            ],
        ));
    }
}
