<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\OrderTotalsService;
use App\Services\Payments\CashOnDeliveryPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly OrderTotalsService $orderTotalsService,
        private readonly CashOnDeliveryPaymentService $paymentService,
    ) {
    }

    public function show(Request $request)
    {
        $lines = Cart::query()
            ->where('user_id', Auth::id())
            ->with(['product', 'variant.attributeValues.attribute'])
            ->get();

        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')->with('error', __('shop.flash.checkout_empty'));
        }

        $discountPercent = (int) $request->session()->get('cart_discount_percent', 0);
        $totals = $this->orderTotalsService->calculate($lines, $discountPercent);

        return view('checkout.show', [
            'lines' => $lines,
            'subtotal' => $totals['subtotal'],
            'shippingAmount' => $totals['shipping_amount'],
            'taxAmount' => $totals['tax_amount'],
            'total' => $totals['total_price'],
            'discountPercent' => $totals['discount_percent'],
            'discountAmount' => $totals['discount_amount'],
            'paymentMethod' => PaymentMethod::CashOnDelivery,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $lines = Cart::query()
            ->where('user_id', Auth::id())
            ->with(['product', 'variant.attributeValues.attribute'])
            ->get();

        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')->with('error', __('shop.flash.checkout_empty'));
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:120',
            'last_name' => 'required|string|max:120',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:40',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:120',
            'state' => 'nullable|string|max:120',
            'postal_code' => 'nullable|string|max:32',
            'notes' => 'nullable|string|max:2000',
            'expected_subtotal' => 'required|numeric|min:0',
            'expected_discount_amount' => 'required|numeric|min:0',
            'expected_shipping_amount' => 'required|numeric|min:0',
            'expected_tax_amount' => 'required|numeric|min:0',
            'expected_total_price' => 'required|numeric|min:0',
        ]);

        foreach ($lines as $line) {
            $availableStock = $line->variant ? $line->variant->stock : $line->product->quantity;
            if ($availableStock < $line->quantity) {
                return back()->withInput()->with('error', __('shop.flash.checkout_stock'));
            }
        }

        $discountPercent = (int) $request->session()->get('cart_discount_percent', 0);
        $totals = $this->orderTotalsService->calculate($lines, $discountPercent);

        foreach ([
            'subtotal' => 'expected_subtotal',
            'discount_amount' => 'expected_discount_amount',
            'shipping_amount' => 'expected_shipping_amount',
            'tax_amount' => 'expected_tax_amount',
            'total_price' => 'expected_total_price',
        ] as $calculatedKey => $requestKey) {
            if ((float) $validated[$requestKey] !== (float) $totals[$calculatedKey]) {
                return back()
                    ->withInput()
                    ->with('error', __('shop.flash.checkout_totals_changed'));
            }
        }

        $fullName = trim($validated['first_name'].' '.$validated['last_name']);

        $order = DB::transaction(function () use ($lines, $validated, $fullName, $totals, $request) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'full_name' => $fullName,
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'city' => $validated['city'],
                'state' => $validated['state'] ?? null,
                'postal_code' => $validated['postal_code'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'subtotal' => $totals['subtotal'],
                'discount_amount' => $totals['discount_amount'],
                'shipping_amount' => $totals['shipping_amount'],
                'tax_amount' => $totals['tax_amount'],
                'total_price' => $totals['total_price'],
                'status' => 'pending',
            ]);

            $order->update($this->paymentService->prepare($order));

            foreach ($lines as $line) {
                $unitPrice = $line->variant ? $line->variant->finalPrice() : (float) $line->product->price;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $line->product_id,
                    'product_variant_id' => $line->product_variant_id,
                    'quantity' => $line->quantity,
                    'price' => $unitPrice,
                ]);

                if ($line->variant) {
                    $line->variant->decrement('stock', $line->quantity);
                } else {
                    $line->product->decrement('quantity', $line->quantity);
                }
            }

            Cart::query()->where('user_id', Auth::id())->delete();
            $request->session()->forget('cart_discount_percent');

            return $order;
        });

        return redirect()
            ->route('checkout.success', $order)
            ->with('success', __('shop.flash.order_placed'));
    }

    public function success(Order $order): View
    {
        abort_unless($order->user_id === Auth::id(), 403);

        $order->load('orderItems.product', 'orderItems.variant.attributeValues.attribute');

        return view('checkout.success', [
            'order' => $order,
        ]);
    }
}
