@extends('layouts.shop')

@section('title', __('shop.admin.invoice_title', ['id' => $order->id, 'brand' => __('shop.brand')]))

@php
    $isRtl = app()->getLocale() === 'ar';
@endphp

@push('styles')
<style>
    .invoice-shell {
        max-width: 960px;
        margin: 0 auto;
    }
    .invoice-card {
        background: #fff;
        border: 1px solid #e9eef5;
        border-radius: 1rem;
    }
    .invoice-hero {
        display: flex;
        justify-content: space-between;
        gap: 1.5rem;
        flex-wrap: wrap;
        padding-bottom: 1.5rem;
        margin-bottom: 1.5rem;
        border-bottom: 1px solid #e9eef5;
    }
    .invoice-brand-mark {
        width: 3rem;
        height: 3rem;
        border-radius: 0.85rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: #fff;
        background: linear-gradient(135deg, var(--shop-primary), var(--shop-primary-dark));
    }
    .invoice-title {
        font-size: 2rem;
        font-weight: 800;
        letter-spacing: 0.04em;
    }
    .invoice-align-end {
        text-align: {{ $isRtl ? 'left' : 'right' }};
    }
    .invoice-align-start {
        text-align: {{ $isRtl ? 'right' : 'left' }};
    }
    .invoice-panel {
        border: 1px solid #eef2f7;
        border-radius: 1rem;
        padding: 1rem 1.1rem;
        background: #f8fafc;
        height: 100%;
    }
    .invoice-label {
        font-size: 0.76rem;
        text-transform: uppercase;
        color: #64748b;
        letter-spacing: 0.06em;
        font-weight: 700;
        margin-bottom: 0.45rem;
    }
    .invoice-table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 0.82rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .invoice-total-card {
        border: 1px solid #dbeafe;
        border-radius: 1rem;
        background: linear-gradient(180deg, #f8fbff 0%, #eef7ff 100%);
        padding: 1rem 1.1rem;
    }
    .invoice-footer-note {
        border-top: 1px solid #e9eef5;
        margin-top: 1.5rem;
        padding-top: 1rem;
        color: #64748b;
        font-size: 0.92rem;
    }
    @media print {
        .navbar, .shop-announcement, .shop-footer, .btn, .alert {
            display: none !important;
        }
        body {
            background: #fff !important;
        }
        .invoice-shell {
            max-width: none;
        }
        .invoice-card {
            border: 0 !important;
            box-shadow: none !important;
            padding: 0 !important;
        }
    }
</style>
@endpush

@section('content')
<div class="invoice-shell">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">{{ __('shop.admin.invoice_title', ['id' => $order->id, 'brand' => __('shop.brand')]) }}</h1>
            <p class="mt-1 text-slate-500">{{ $order->created_at?->format('Y-m-d H:i') }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.orders') }}" class="btn btn-outline-secondary">{{ __('shop.admin.back_orders') }}</a>
            <a href="{{ route('admin.orders.invoice-pdf', $order) }}" class="btn btn-outline-shop">{{ __('shop.admin.download_pdf') }}</a>
            <button type="button" class="btn btn-shop" onclick="window.print()">{{ __('shop.admin.print_invoice') }}</button>
        </div>
    </div>

    <div class="invoice-card shadow-sm p-4">
        <div class="invoice-hero">
            <div>
                <div class="mb-3 flex items-center gap-3">
                    <div class="invoice-brand-mark">S</div>
                    <div>
                        <div class="invoice-title">{{ $storeName }}</div>
                        @if ($storeAddress)
                            <div class="text-secondary">{{ $storeAddress }}</div>
                        @endif
                        <div class="text-secondary">
                            @if ($storeEmail)
                                <span>{{ $storeEmail }}</span>
                            @endif
                            @if ($storePhone)
                                <span>{{ $storeEmail ? ' · ' : '' }}{{ $storePhone }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="invoice-panel invoice-align-start" style="min-width: 280px;">
                <div class="invoice-label">{{ __('shop.admin.invoice_title', ['id' => $order->id, 'brand' => __('shop.brand')]) }}</div>
                <div class="mb-1"><strong>#{{ $order->id }}</strong></div>
                <div class="mb-1">{{ __('shop.admin.date') }}: {{ $order->created_at?->format('Y-m-d H:i') }}</div>
                <div class="mb-1">{{ __('shop.admin.status') }}: <strong>{{ __('shop.order_status.'.$order->status) }}</strong></div>
                <div>{{ __('shop.admin.items') }}: <strong>{{ $order->orderItems->sum('quantity') }}</strong></div>
            </div>
        </div>

        <div class="mb-4 grid gap-4 md:grid-cols-2">
            <div>
                <div class="invoice-panel">
                    <div class="invoice-label">{{ __('shop.admin.customer_details') }}</div>
                    <div class="fw-semibold mb-1">{{ $order->full_name }}</div>
                    <div>{{ $order->email }}</div>
                    <div>{{ $order->phone ?: '-' }}</div>
                    @if ($order->user)
                        <div class="mt-2 small text-secondary">{{ __('shop.admin.user') }}: {{ $order->user->name }}</div>
                    @endif
                </div>
            </div>
            <div>
                <div class="invoice-panel">
                    <div class="invoice-label">{{ __('shop.admin.shipping_details_title') }}</div>
                    <div>{{ $order->address }}</div>
                    <div>{{ $order->city }}{{ $order->state ? ', '.$order->state : '' }}</div>
                    <div>{{ $order->postal_code ?: '-' }}</div>
                </div>
            </div>
        </div>

        <div class="table-responsive mb-4">
            <table class="table align-middle invoice-table">
                <thead class="table-light">
                    <tr>
                        <th>{{ __('shop.admin.product') }}</th>
                        <th>{{ __('shop.admin.variant_attributes') }}</th>
                        <th>{{ __('shop.admin.quantity') }}</th>
                        <th>{{ __('shop.admin.price') }}</th>
                        <th class="text-end">{{ __('shop.admin.line_total') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->orderItems as $item)
                        <tr>
                            <td>{{ $item->product?->localName() ?? __('shop.checkout_success.removed_product') }}</td>
                            <td class="invoice-align-start">{{ $item->variant?->optionSummary() ?: '-' }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>${{ number_format((float) $item->price, 2) }}</td>
                            <td class="invoice-align-end">${{ number_format((float) $item->price * $item->quantity, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex justify-end">
            <div class="w-full max-w-md">
                <div class="invoice-total-card">
                    <div class="mb-2 flex justify-between"><span>{{ __('shop.cart.subtotal') }}</span><strong class="invoice-align-end">${{ number_format((float) $order->subtotal, 2) }}</strong></div>
                    <div class="mb-2 flex justify-between"><span>{{ __('shop.checkout.discount_line') }}</span><strong class="invoice-align-end">- ${{ number_format((float) $order->discount_amount, 2) }}</strong></div>
                    <div class="mb-2 flex justify-between"><span>{{ __('shop.cart.shipping') }}</span><strong class="invoice-align-end">${{ number_format((float) $order->shipping_amount, 2) }}</strong></div>
                    <div class="mb-2 flex justify-between"><span>{{ __('shop.cart.tax') }}</span><strong class="invoice-align-end">${{ number_format((float) $order->tax_amount, 2) }}</strong></div>
                    <div class="mb-2 flex justify-between"><span>{{ __('shop.admin.payment_method') }}</span><strong class="invoice-align-end">{{ __('shop.payment_method.'.$order->payment_method) }}</strong></div>
                    <div class="mb-2 flex justify-between"><span>{{ __('shop.admin.payment_status') }}</span><strong class="invoice-align-end">{{ __('shop.payment_status.'.$order->payment_status) }}</strong></div>
                    <div class="mt-2 flex justify-between border-t border-slate-200 pt-2"><span>{{ __('shop.admin.total') }}</span><strong class="invoice-align-end">${{ number_format((float) $order->total_price, 2) }}</strong></div>
                </div>
            </div>
        </div>

        @if ($order->notes)
            <div class="invoice-footer-note">
                <div class="invoice-label">{{ __('shop.checkout.order_notes') }}</div>
                <div>{{ $order->notes }}</div>
            </div>
        @else
            <div class="invoice-footer-note">
                {{ __('shop.admin.invoice_footer_note') }}
            </div>
        @endif
    </div>
</div>
@endsection
