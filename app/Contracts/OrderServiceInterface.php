<?php

namespace App\Contracts;

use App\DataTransferObjects\OrderData;
use App\Models\Order;

interface OrderServiceInterface
{
    public function place(OrderData $data): Order;
}
