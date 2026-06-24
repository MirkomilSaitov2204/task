<?php

namespace App\Contracts;

use App\DataTransferObjects\PurchaseData;
use App\Models\Batch;

interface PurchaseServiceInterface
{
    public function purchase(PurchaseData $data): Batch;
}
