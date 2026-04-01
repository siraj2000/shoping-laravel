<?php

namespace Tests\Unit;

use App\Models\Cart;
use App\Models\Product;
use App\Services\OrderTotalsService;
use Illuminate\Support\Collection;
use Tests\TestCase;

class OrderTotalsServiceTest extends TestCase
{
    public function test_it_calculates_consistent_totals(): void
    {
        $product = Product::factory()->make([
            'price' => 50,
        ]);

        $line = new Cart([
            'quantity' => 2,
        ]);
        $line->setRelation('product', $product);
        $line->setRelation('variant', null);

        $totals = app(OrderTotalsService::class)->calculate(new Collection([$line]), 10);

        $this->assertSame(100.0, $totals['subtotal']);
        $this->assertSame(10, $totals['discount_percent']);
        $this->assertSame(10.0, $totals['discount_amount']);
        $this->assertSame(90.0, $totals['discounted_subtotal']);
        $this->assertSame(0.0, $totals['shipping_amount']);
        $this->assertSame(2.52, $totals['tax_amount']);
        $this->assertSame(92.52, $totals['total_price']);
    }
}
