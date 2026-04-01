@extends('layouts.shop')

@section('title', __('shop.checkout_success.title', ['brand' => __('shop.brand')]))

@section('content')
@php
    $statusLabel = __('shop.order_status.'.$order->status);
    if (str_starts_with($statusLabel, 'shop.order_status.')) {
        $statusLabel = $order->status;
    }
@endphp
<div class="mx-auto max-w-4xl space-y-8">
    <div class="text-center">
        <span class="mx-auto inline-flex h-20 w-20 items-center justify-center rounded-full bg-emerald-100 text-4xl text-emerald-600">
            <i class="bi bi-check-circle-fill"></i>
        </span>
        <h1 class="mt-5 text-3xl font-bold text-slate-900">{{ __('shop.checkout_success.thanks') }}</h1>
        <p class="mt-2 text-slate-500">{{ __('shop.checkout_success.order_num', ['id' => $order->id, 'status' => $statusLabel]) }}</p>
        <div class="mt-6 flex flex-wrap justify-center gap-3">
            <a href="{{ route('home') }}" class="btn btn-shop">{{ __('shop.checkout_success.back_home') }}</a>
            <a href="{{ route('products.index') }}" class="btn btn-outline-shop">{{ __('shop.checkout_success.continue') }}</a>
        </div>
    </div>

    <div class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm">
        <div class="px-6 py-6 sm:px-8">
            <h2 class="text-sm font-bold uppercase tracking-[0.2em] text-slate-400">{{ __('shop.checkout_success.details') }}</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-[180px_1fr] text-sm">
                <div class="text-slate-500">{{ __('shop.checkout_success.total_paid') }}</div>
                <div class="font-semibold text-slate-900">${{ number_format($order->total_price, 2) }}</div>

                <div class="text-slate-500">{{ __('shop.checkout_success.ship_to') }}</div>
                <div class="leading-6 text-slate-700">
                    {{ $order->full_name }}<br>
                    {{ $order->address }}<br>
                    {{ $order->city }}
                    @if ($order->state), {{ $order->state }}@endif
                    @if ($order->postal_code) {{ $order->postal_code }}@endif
                </div>
            </div>

            <div class="my-6 border-t border-slate-200"></div>

            <h3 class="text-sm font-bold uppercase tracking-[0.2em] text-slate-400">{{ __('shop.checkout_success.items') }}</h3>
            <ul class="mt-4 space-y-3 text-sm">
                @foreach ($order->orderItems as $item)
                    <li class="flex flex-col gap-2 rounded-2xl border border-slate-200 px-4 py-3 sm:flex-row sm:items-start sm:justify-between">
                        <span class="text-slate-700">
                            {{ $item->product ? $item->product->localName() : __('shop.checkout_success.removed_product') }}
                            @if ($item->variant)
                                <small class="mt-1 block text-slate-500">{{ $item->variant->optionSummary() }} ({{ $item->variant->sku }})</small>
                            @endif
                            <span class="mt-1 block text-slate-500">× {{ $item->quantity }}</span>
                        </span>
                        <span class="font-semibold text-slate-900">${{ number_format((float) $item->price * $item->quantity, 2) }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
