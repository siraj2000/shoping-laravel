<?php

namespace App\Services;

use App\Models\Cart;
use Illuminate\Support\Collection;

class OrderTotalsService
{
    public function calculate(Collection $lines, int $discountPercent = 0): array
    {
        $subtotal = round($lines->sum(function (Cart $line): float {
            $unitPrice = $line->variant ? $line->variant->finalPrice() : (float) $line->product->price;

            return $unitPrice * $line->quantity;
        }), 2);

        $discountPercent = max(0, min(100, $discountPercent));
        $discountAmount = round($subtotal * ($discountPercent / 100), 2);
        $discountedSubtotal = round(max(0, $subtotal - $discountAmount), 2);
        $shippingAmount = $subtotal >= 100 || $subtotal <= 0 ? 0.0 : 9.99;
        $taxAmount = round($discountedSubtotal * 0.028, 2);
        $totalPrice = round($discountedSubtotal + $shippingAmount + $taxAmount, 2);

        return [
            'subtotal' => $subtotal,
            'discount_percent' => $discountPercent,
            'discount_amount' => $discountAmount,
            'discounted_subtotal' => $discountedSubtotal,
            'shipping_amount' => $shippingAmount,
            'tax_amount' => $taxAmount,
            'total_price' => $totalPrice,
        ];
    }
}
