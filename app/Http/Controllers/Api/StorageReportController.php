<?php

namespace App\Http\Controllers\Api;

use App\Contracts\InventoryServiceInterface;
use App\Http\Controllers\Controller;
use App\Models\Storage;
use Illuminate\Http\JsonResponse;

class StorageReportController extends Controller
{
    public function __construct(
        private readonly InventoryServiceInterface $inventory,
    ) {}

    public function index(?Storage $storage = null): JsonResponse
    {
        return response()->json([
            'data' => $this->inventory->remainingByDate($storage),
        ]);
    }
}
