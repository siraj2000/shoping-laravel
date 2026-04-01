@extends('layouts.shop')

@section('title', __('shop.checkout.title', ['brand' => __('shop.brand')]))

@push('styles')
<style>
    .checkout-panel {
        border-radius: 1rem;
    }
    .checkout-stepper {
        max-width: 520px;
        margin: 0 auto 2rem;
    }
    .checkout-stepper .step {
        position: relative;
        flex: 1;
        text-align: center;
        font-size: 0.85rem;
    }
</style>
@endpush

@section('content')
<nav aria-label="{{ __('shop.a11y.breadcrumb') }}" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="hover:text-shop">{{ __('shop.checkout.breadcrumb_home') }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('cart.index') }}" class="hover:text-shop">{{ __('shop.checkout.breadcrumb_cart') }}</a></li>
        <li class="breadcrumb-item text-slate-900">{{ __('shop.checkout.breadcrumb_checkout') }}</li>
    </ol>
</nav>

<section class="mb-8 rounded-[2rem] border border-slate-200/80 bg-white px-6 py-8 shadow-sm sm:px-8">
    <div class="mb-6">
        <div class="mb-2 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Checkout</div>
        <h1 class="text-3xl font-bold text-slate-900">{{ __('shop.checkout.breadcrumb_checkout') }}</h1>
    </div>
    <div class="mx-auto grid max-w-2xl grid-cols-3 gap-3 px-2">
        <div class="rounded-full bg-shop-primary px-4 py-3 text-center text-sm font-semibold text-white">{{ __('shop.checkout.step_shipping') }}</div>
        <div class="rounded-full bg-shop-primary px-4 py-3 text-center text-sm font-semibold text-white">{{ __('shop.checkout.step_payment') }}</div>
        <div class="rounded-full bg-slate-100 px-4 py-3 text-center text-sm font-semibold text-slate-500">{{ __('shop.checkout.step_review') }}</div>
    </div>
</section>

<form method="post" action="{{ route('checkout.store') }}" class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_380px]">
    @csrf
    <input type="hidden" name="expected_subtotal" value="{{ number_format($subtotal, 2, '.', '') }}">
    <input type="hidden" name="expected_discount_amount" value="{{ number_format($discountAmount, 2, '.', '') }}">
    <input type="hidden" name="expected_shipping_amount" value="{{ number_format($shippingAmount, 2, '.', '') }}">
    <input type="hidden" name="expected_tax_amount" value="{{ number_format($taxAmount, 2, '.', '') }}">
    <input type="hidden" name="expected_total_price" value="{{ number_format($total, 2, '.', '') }}">
    <div>
        <div class="mb-6 rounded-[2rem] border border-slate-200/80 bg-white p-6 shadow-sm">
                <h2 class="h5 fw-bold mb-3"><i class="bi bi-truck text-shop me-2"></i>{{ __('shop.checkout.shipping_details') }}</h2>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="form-label">{{ __('shop.checkout.first_name') }}</label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}" class="form-control @error('first_name') is-invalid @enderror" required>
                        @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="form-label">{{ __('shop.checkout.last_name') }}</label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}" class="form-control @error('last_name') is-invalid @enderror" required>
                        @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="form-label">{{ __('shop.checkout.email') }}</label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="form-label">{{ __('shop.checkout.phone') }}</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" required>
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
        </div>

        <div class="mb-6 rounded-[2rem] border border-slate-200/80 bg-white p-6 shadow-sm">
                <h2 class="h5 fw-bold mb-3"><i class="bi bi-geo-alt text-shop me-2"></i>{{ __('shop.checkout.shipping_address') }}</h2>
                <div class="grid gap-4 md:grid-cols-12">
                    <div class="md:col-span-12">
                        <label class="form-label">{{ __('shop.checkout.street') }}</label>
                        <input type="text" name="address" value="{{ old('address') }}" class="form-control @error('address') is-invalid @enderror" required>
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="md:col-span-6">
                        <label class="form-label">{{ __('shop.checkout.city') }}</label>
                        <input type="text" name="city" value="{{ old('city') }}" class="form-control @error('city') is-invalid @enderror" required>
                        @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="md:col-span-3">
                        <label class="form-label">{{ __('shop.checkout.state') }}</label>
                        <input type="text" name="state" value="{{ old('state') }}" class="form-control @error('state') is-invalid @enderror">
                        @error('state')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="md:col-span-3">
                        <label class="form-label">{{ __('shop.checkout.zip') }}</label>
                        <input type="text" name="postal_code" value="{{ old('postal_code') }}" class="form-control @error('postal_code') is-invalid @enderror">
                        @error('postal_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" checked disabled id="billSame">
                    <label class="form-check-label text-secondary" for="billSame">{{ __('shop.checkout.billing_same') }}</label>
                </div>
        </div>

        <div class="mb-6 rounded-[2rem] border border-slate-200/80 bg-white p-6 shadow-sm">
                <h2 class="h5 fw-bold mb-3"><i class="bi bi-credit-card text-shop me-2"></i>{{ __('shop.checkout.payment') }}</h2>
                <p class="small text-secondary mb-3">{{ __('shop.checkout.payment_note') }}</p>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <div class="fw-semibold mb-1">{{ __('shop.checkout.payment_method_label') }}</div>
                    <div>{{ __('shop.checkout.payment_method_cod') }}</div>
                    <div class="small text-secondary mt-2">{{ __('shop.checkout.payment_method_cod_hint') }}</div>
                </div>
        </div>

        <div class="rounded-[2rem] border border-slate-200/80 bg-white p-6 shadow-sm">
                <h2 class="h5 fw-bold mb-3">{{ __('shop.checkout.order_notes') }}</h2>
                <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror" placeholder="{{ __('shop.checkout.notes_ph') }}">{{ old('notes') }}</textarea>
                @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div>
        <div class="sticky-summary rounded-[2rem] border border-slate-200/80 bg-white p-6 shadow-sm">
                <h2 class="h6 fw-bold mb-3">{{ __('shop.checkout.summary') }}</h2>
                <ul class="mb-4 space-y-3 text-sm">
                    @foreach ($lines as $line)
                        @php
                            $p = $line->product;
                            $unitPrice = $line->variant ? $line->variant->finalPrice() : (float) $p->price;
                        @endphp
                        <li class="flex gap-3 rounded-2xl border border-slate-200 px-3 py-3">
                            <x-product-thumb :product="$p" class="h-12 w-12 rounded-xl object-cover" />
                            <div class="flex-grow-1">
                                <div class="fw-semibold">{{ Str::limit($p->localName(), 40) }}</div>
                                <div class="text-secondary">{{ __('shop.checkout.qty_line', ['qty' => $line->quantity, 'price' => '$'.number_format($unitPrice, 2)]) }}</div>
                                @if ($line->variant)
                                    <div class="text-muted">{{ $line->variant->optionSummary() }}</div>
                                    <div class="text-muted">{{ $line->variant->sku }}</div>
                                @elseif ($p->color)
                                    <div class="text-muted">{{ __('shop.checkout.color', ['color' => $p->localColor()]) }}</div>
                                @endif
                            </div>
                            <div class="font-semibold">${{ number_format($unitPrice * $line->quantity, 2) }}</div>
                        </li>
                    @endforeach
                </ul>
                <div class="my-4 border-t border-slate-200"></div>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-secondary">{{ __('shop.cart.subtotal') }}</span>
                    <span>${{ number_format($subtotal, 2) }}</span>
                </div>
                @if ($discountPercent > 0)
                    <div class="d-flex justify-content-between small mb-2 text-success">
                        <span>{{ __('shop.checkout.discount_line') }}</span>
                        <span>- ${{ number_format($discountAmount, 2) }}</span>
                    </div>
                @endif
                <div class="d-flex justify-content-between small mb-3">
                    <span class="text-secondary">{{ __('shop.cart.discounted_total') }}</span>
                    <span>${{ number_format($subtotal - $discountAmount, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-secondary">{{ __('shop.cart.shipping') }}</span>
                    <span>${{ number_format($shippingAmount, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between small mb-3">
                    <span class="text-secondary">{{ __('shop.cart.tax') }}</span>
                    <span>${{ number_format($taxAmount, 2) }}</span>
                </div>
                <div class="mb-4 rounded-2xl bg-slate-50 px-4 py-4">
                    <div class="flex justify-between text-lg font-bold">
                    <span>{{ __('shop.checkout.total_label') }}</span>
                    <span class="text-shop">${{ number_format($total, 2) }}</span>
                    </div>
                </div>
                <button type="submit" class="btn btn-shop w-100 btn-lg">
                    <i class="bi bi-bag-check me-1"></i> {{ __('shop.checkout.pay_button') }}
                </button>
                <p class="small text-muted mt-2 mb-0 text-center">{{ __('shop.checkout.demo_note') }}</p>
        </div>
    </div>
</form>
@endsection
