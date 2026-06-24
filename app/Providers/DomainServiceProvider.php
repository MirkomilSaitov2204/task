<?php

namespace App\Providers;

use App\Contracts\BatchRefundServiceInterface;
use App\Contracts\InventoryServiceInterface;
use App\Contracts\OrderServiceInterface;
use App\Contracts\ProfitServiceInterface;
use App\Contracts\PurchaseServiceInterface;
use App\Contracts\StockAllocatorInterface;
use App\Services\BatchRefundService;
use App\Services\InventoryService;
use App\Services\OrderService;
use App\Services\ProfitService;
use App\Services\PurchaseService;
use App\Services\StockAllocator;
use Illuminate\Support\ServiceProvider;

class DomainServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    private array $serviceBindings = [
        StockAllocatorInterface::class => StockAllocator::class,
        PurchaseServiceInterface::class => PurchaseService::class,
        BatchRefundServiceInterface::class => BatchRefundService::class,
        OrderServiceInterface::class => OrderService::class,
        InventoryServiceInterface::class => InventoryService::class,
        ProfitServiceInterface::class => ProfitService::class,
    ];

    public function register(): void
    {
        foreach ($this->serviceBindings as $contract => $concrete) {
            $this->app->bind($contract, $concrete);
        }
    }
}
