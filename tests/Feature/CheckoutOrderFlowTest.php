<?php

namespace Tests\Feature;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderTotalsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutOrderFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_requires_verified_email(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('checkout.show'))
            ->assertRedirect(route('verification.notice'));
    }

    public function test_verified_user_can_create_order_with_consistent_totals(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'price' => 50,
            'quantity' => 5,
        ]);

        $line = Cart::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $totals = app(OrderTotalsService::class)->calculate(collect([
            $line->load('product', 'variant'),
        ]), 0);

        $response = $this->actingAs($user)->post(route('checkout.store'), [
            'first_name' => 'Demo',
            'last_name' => 'Customer',
            'email' => $user->email,
            'phone' => '123456',
            'address' => 'Street 1',
            'city' => 'Tripoli',
            'state' => 'Tripoli',
            'postal_code' => '218',
            'notes' => 'Handle with care',
            'expected_subtotal' => $totals['subtotal'],
            'expected_discount_amount' => $totals['discount_amount'],
            'expected_shipping_amount' => $totals['shipping_amount'],
            'expected_tax_amount' => $totals['tax_amount'],
            'expected_total_price' => $totals['total_price'],
        ]);

        $order = Order::firstOrFail();

        $response->assertRedirect(route('checkout.success', $order));
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'subtotal' => $totals['subtotal'],
            'discount_amount' => $totals['discount_amount'],
            'shipping_amount' => $totals['shipping_amount'],
            'tax_amount' => $totals['tax_amount'],
            'total_price' => $totals['total_price'],
            'payment_method' => PaymentMethod::CashOnDelivery->value,
            'payment_status' => PaymentStatus::Unpaid->value,
        ]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 50,
        ]);
        $this->assertSame(3, $product->fresh()->quantity);
        $this->assertDatabaseCount('carts', 0);
    }

    public function test_checkout_fails_when_stock_is_insufficient(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'price' => 40,
            'quantity' => 1,
        ]);

        $line = Cart::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $totals = app(OrderTotalsService::class)->calculate(collect([
            $line->load('product', 'variant'),
        ]), 0);

        $this->actingAs($user)->from(route('checkout.show'))->post(route('checkout.store'), [
            'first_name' => 'Demo',
            'last_name' => 'Customer',
            'email' => $user->email,
            'phone' => '123456',
            'address' => 'Street 1',
            'city' => 'Tripoli',
            'expected_subtotal' => $totals['subtotal'],
            'expected_discount_amount' => $totals['discount_amount'],
            'expected_shipping_amount' => $totals['shipping_amount'],
            'expected_tax_amount' => $totals['tax_amount'],
            'expected_total_price' => $totals['total_price'],
        ])->assertRedirect(route('checkout.show'));

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_checkout_fails_when_expected_totals_do_not_match(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'price' => 20,
            'quantity' => 5,
        ]);

        $line = Cart::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $totals = app(OrderTotalsService::class)->calculate(collect([
            $line->load('product', 'variant'),
        ]), 0);

        $this->actingAs($user)->from(route('checkout.show'))->post(route('checkout.store'), [
            'first_name' => 'Demo',
            'last_name' => 'Customer',
            'email' => $user->email,
            'phone' => '123456',
            'address' => 'Street 1',
            'city' => 'Tripoli',
            'expected_subtotal' => $totals['subtotal'],
            'expected_discount_amount' => $totals['discount_amount'],
            'expected_shipping_amount' => $totals['shipping_amount'],
            'expected_tax_amount' => $totals['tax_amount'],
            'expected_total_price' => $totals['total_price'] + 10,
        ])->assertRedirect(route('checkout.show'));

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('carts', 1);
    }
}
