<?php

namespace App\Services\Payments;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;

class CashOnDeliveryPaymentService implements PaymentServiceInterface
{
    public function prepare(Order $order): array
    {
        return [
            'payment_method' => PaymentMethod::CashOnDelivery->value,
            'payment_status' => PaymentStatus::Unpaid->value,
        ];
    }
}
