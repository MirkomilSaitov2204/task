<?php

namespace App\Http\Controllers\Api;

use App\Contracts\InventoryServiceInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class ProductAvailabilityController extends Controller
{
    public function __construct(
        private readonly InventoryServiceInterface $inventory,
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => $this->inventory->availableProducts(),
        ]);
    }
}
