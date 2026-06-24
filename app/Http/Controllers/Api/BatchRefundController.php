<?php

namespace App\Http\Controllers\Api;

use App\Contracts\BatchRefundServiceInterface;
use App\DataTransferObjects\BatchRefundData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreBatchRefundRequest;
use App\Http\Resources\BatchRefundResource;
use App\Models\Batch;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class BatchRefundController extends Controller
{
    public function __construct(
        private readonly BatchRefundServiceInterface $refunds,
    ) {}

    public function store(StoreBatchRefundRequest $request, Batch $batch): JsonResponse
    {
        $refunds = $this->refunds->refund(
            $batch,
            BatchRefundData::fromArray($batch->id, $request->validated()),
        );

        return BatchRefundResource::collection($refunds)
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }
}
