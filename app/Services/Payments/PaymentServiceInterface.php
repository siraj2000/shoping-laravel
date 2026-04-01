<?php

namespace App\Services\Payments;

use App\Models\Order;

interface PaymentServiceInterface
{
    public function prepare(Order $order): array;
}
