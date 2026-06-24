<?php

namespace App\Http\Controllers\Api;

use App\Contracts\PurchaseServiceInterface;
use App\DataTransferObjects\PurchaseData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StorePurchaseRequest;
use App\Http\Resources\BatchResource;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class PurchaseController extends Controller
{
    public function __construct(
        private readonly PurchaseServiceInterface $purchases,
    ) {}

    public function store(StorePurchaseRequest $request): JsonResponse
    {
        $batch = $this->purchases->purchase(
            PurchaseData::fromArray($request->validated()),
        );

        return BatchResource::make($batch)
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }
}
