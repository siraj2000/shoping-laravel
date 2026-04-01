<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\OrderTotalsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(
        private readonly OrderTotalsService $orderTotalsService,
    ) {
    }

    public function index(Request $request): View
    {
        $lines = Cart::query()
            ->where('user_id', Auth::id())
            ->with(['product.category', 'variant.attributeValues.attribute'])
            ->get();

        $discountPercent = (int) $request->session()->get('cart_discount_percent', 0);
        $totals = $this->orderTotalsService->calculate($lines, $discountPercent);

        $recommendations = Product::query()
            ->where('status', true)
            ->whereNotIn('id', $lines->pluck('product_id'))
            ->inRandomOrder()
            ->take(4)
            ->with('category')
            ->get();

        return view('cart.index', [
            'lines' => $lines,
            'subtotal' => $totals['subtotal'],
            'shipping' => $totals['shipping_amount'],
            'tax' => $totals['tax_amount'],
            'total' => $totals['total_price'],
            'discountPercent' => $totals['discount_percent'],
            'discountAmount' => $totals['discount_amount'],
            'recommendations' => $recommendations,
        ]);
    }

    public function add(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'product_variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'required|integer|min:1|max:999',
        ]);

        $product = Product::query()
            ->where('id', $data['product_id'])
            ->where('status', true)
            ->firstOrFail();

        $variant = null;
        $availableStock = $product->quantity;

        if (! empty($data['product_variant_id'])) {
            $variant = ProductVariant::query()
                ->where('id', $data['product_variant_id'])
                ->where('product_id', $product->id)
                ->where('is_active', true)
                ->firstOrFail();

            $availableStock = $variant->stock;
        }

        if ($availableStock < $data['quantity']) {
            return back()->with('error', __('shop.flash.cart_stock'));
        }

        $line = Cart::query()
            ->where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->when(
                $variant,
                fn ($q) => $q->where('product_variant_id', $variant->id),
                fn ($q) => $q->whereNull('product_variant_id')
            )
            ->first();

        $newQty = $line ? $line->quantity + $data['quantity'] : $data['quantity'];

        if ($availableStock < $newQty) {
            return back()->with('error', __('shop.flash.cart_stock_max'));
        }

        Cart::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'product_variant_id' => $variant?->id,
            ],
            [
                'quantity' => $newQty,
            ]
        );

        return back()->with('success', __('shop.flash.cart_added'));
    }

    public function update(Request $request, Cart $cart): RedirectResponse
    {
        $this->authorizeCart($cart);

        $data = $request->validate([
            'quantity' => 'required|integer|min:1|max:999',
        ]);

        $availableStock = $cart->variant ? $cart->variant->stock : $cart->product->quantity;
        if ($availableStock < $data['quantity']) {
            return back()->with('error', __('shop.flash.cart_update_stock'));
        }

        $cart->update(['quantity' => $data['quantity']]);

        return back()->with('success', __('shop.flash.cart_updated'));
    }

    public function remove(Cart $cart): RedirectResponse
    {
        $this->authorizeCart($cart);
        $cart->delete();

        return back()->with('success', __('shop.flash.cart_removed'));
    }

    public function clear(): RedirectResponse
    {
        Cart::query()->where('user_id', Auth::id())->delete();
        request()->session()->forget('cart_discount_percent');

        return back()->with('success', __('shop.flash.cart_cleared'));
    }

    public function applyPromo(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'promo_code' => 'required|string|max:50',
        ]);

        $code = strtoupper(trim($data['promo_code']));

        if ($code === 'SAVE10') {
            $request->session()->put('cart_discount_percent', 10);

            return back()->with('success', __('shop.flash.promo_ok'));
        }

        $request->session()->forget('cart_discount_percent');

        return back()->with('error', __('shop.flash.promo_bad'));
    }

    private function authorizeCart(Cart $cart): void
    {
        abort_unless($cart->user_id === Auth::id(), 403);
    }
}
