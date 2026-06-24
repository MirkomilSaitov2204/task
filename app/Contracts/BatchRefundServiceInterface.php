<?php

namespace App\Contracts;

use App\DataTransferObjects\BatchRefundData;
use App\Models\Batch;
use App\Models\BatchRefund;
use Illuminate\Support\Collection;

interface BatchRefundServiceInterface
{
    /**
     * @return Collection<int, BatchRefund>
     */
    public function refund(Batch $batch, BatchRefundData $data): Collection;
}
