<?php

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use RuntimeException;

abstract class DomainException extends RuntimeException
{
    protected int $status = Response::HTTP_UNPROCESSABLE_ENTITY;

    /**
     * @return array<string, mixed>
     */
    protected function errorContext(): array
    {
        return [];
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
            'context' => $this->errorContext(),
        ], $this->status);
    }
}
