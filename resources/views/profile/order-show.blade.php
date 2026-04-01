@extends('layouts.shop')

@section('title', 'Order Details')

@section('content')
@php
    $statusLabel = __('shop.order_status.'.$order->status);
    if (str_starts_with($statusLabel, 'shop.order_status.')) {
        $statusLabel = ucfirst($order->status);
    }
@endphp

<nav aria-label="{{ __('shop.a11y.breadcrumb') }}" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="hover:text-shop">{{ __('shop.nav.home') }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('profile.show') }}" class="hover:text-shop">My profile</a></li>
        <li class="breadcrumb-item text-slate-900">Order #{{ $order->id }}</li>
    </ol>
</nav>

<div class="mx-auto max-w-5xl space-y-8">
    <section class="rounded-[2rem] border border-slate-200/80 bg-white px-6 py-8 shadow-sm sm:px-8">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <div class="mb-2 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Order details</div>
                <h1 class="text-3xl font-bold text-slate-900">Order #{{ $order->id }}</h1>
                <p class="mt-2 text-slate-500">Placed on {{ optional($order->created_at)->format('M d, Y \a\t h:i A') }} with status {{ $statusLabel }}.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary">Back to profile</a>
                <a href="{{ route('products.index') }}" class="btn btn-shop">Shop again</a>
            </div>
        </div>
    </section>

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">
        <section class="card">
            <div class="card-header">
                <h2 class="text-lg font-bold text-slate-900">Items in this order</h2>
                <p class="mt-1 text-sm text-slate-500">A full summary of the products you purchased.</p>
            </div>
            <div class="card-body">
                <ul class="space-y-3">
                    @foreach ($order->orderItems as $item)
                        <li class="flex flex-col gap-3 rounded-2xl border border-slate-200 px-4 py-4 sm:flex-row sm:items-start sm:justify-between">
                            <div class="flex gap-4">
                                <div class="h-16 w-16 overflow-hidden rounded-2xl bg-slate-100">
                                    @if ($item->product)
                                        <x-product-thumb :product="$item->product" class="h-full w-full object-cover" />
                                    @else
                                        <div class="flex h-full w-full items-center justify-center text-slate-400">
                                            <i class="bi bi-bag"></i>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <div class="font-semibold text-slate-900">
                                        {{ $item->product ? $item->product->localName() : 'Removed product' }}
                                    </div>
                                    @if ($item->variant)
                                        <div class="mt-1 text-sm text-slate-500">{{ $item->variant->optionSummary() }}</div>
                                        <div class="text-sm text-slate-500">{{ $item->variant->sku }}</div>
                                    @endif
                                    <div class="mt-2 text-sm text-slate-500">Quantity: {{ $item->quantity }}</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm text-slate-500">Unit price</div>
                                <div class="font-semibold text-slate-900">${{ number_format((float) $item->price, 2) }}</div>
                                <div class="mt-2 text-sm text-slate-500">Line total</div>
                                <div class="font-semibold text-slate-900">${{ number_format((float) $item->price * $item->quantity, 2) }}</div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <aside class="space-y-6">
            <section class="card">
                <div class="card-header">
                    <h2 class="text-lg font-bold text-slate-900">Summary</h2>
                </div>
                <div class="card-body space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Subtotal</span>
                        <span class="font-semibold text-slate-900">${{ number_format((float) $order->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Discount</span>
                        <span class="font-semibold text-slate-900">${{ number_format((float) $order->discount_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Shipping</span>
                        <span class="font-semibold text-slate-900">${{ number_format((float) $order->shipping_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Tax</span>
                        <span class="font-semibold text-slate-900">${{ number_format((float) $order->tax_amount, 2) }}</span>
                    </div>
                    <div class="border-t border-slate-200 pt-3">
                        <div class="flex justify-between">
                            <span class="font-semibold text-slate-900">Total</span>
                            <span class="text-lg font-bold text-slate-900">${{ number_format((float) $order->total_price, 2) }}</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="card">
                <div class="card-header">
                    <h2 class="text-lg font-bold text-slate-900">Shipping details</h2>
                </div>
                <div class="card-body space-y-2 text-sm text-slate-500">
                    <div class="font-semibold text-slate-900">{{ $order->full_name }}</div>
                    <div>{{ $order->email }}</div>
                    <div>{{ $order->phone }}</div>
                    <div>{{ $order->address }}</div>
                    <div>
                        {{ $order->city }}
                        @if ($order->state), {{ $order->state }}@endif
                        @if ($order->postal_code) {{ $order->postal_code }}@endif
                    </div>
                    @if ($order->notes)
                        <div class="rounded-2xl bg-slate-50 px-4 py-4 text-slate-600">
                            <div class="mb-1 text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Notes</div>
                            {{ $order->notes }}
                        </div>
                    @endif
                </div>
            </section>
        </aside>
    </div>
</div>
@endsection
