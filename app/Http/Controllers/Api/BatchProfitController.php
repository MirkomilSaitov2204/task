<?php

namespace App\Http\Controllers\Api;

use App\Contracts\ProfitServiceInterface;
use App\Http\Controllers\Controller;
use App\Models\Batch;
use Illuminate\Http\JsonResponse;

class BatchProfitController extends Controller
{
    public function __construct(
        private readonly ProfitServiceInterface $profit,
    ) {}

    public function show(Batch $batch): JsonResponse
    {
        return response()->json([
            'data' => $this->profit->forBatch($batch),
        ]);
    }
}
