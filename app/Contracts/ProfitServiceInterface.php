<?php

namespace App\Contracts;

use App\Models\Batch;

interface ProfitServiceInterface
{
    /**
     * @return array<string, mixed>
     */
    public function forBatch(Batch $batch): array;
}
