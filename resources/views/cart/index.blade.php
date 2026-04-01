@extends('layouts.shop')

@section('title', __('shop.cart.title', ['brand' => __('shop.brand')]))

@section('content')
@php
    $qtyTotal = $lines->sum('quantity');
@endphp
<nav aria-label="{{ __('shop.a11y.breadcrumb') }}" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="hover:text-shop">{{ __('shop.cart.breadcrumb_home') }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="hover:text-shop">{{ __('shop.cart.breadcrumb_shop') }}</a></li>
        <li class="breadcrumb-item text-slate-900">{{ __('shop.cart.breadcrumb_cart') }}</li>
    </ol>
</nav>

<section class="mb-8 rounded-[2rem] border border-slate-200/80 bg-white px-6 py-8 shadow-sm sm:px-8">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <div class="mb-2 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Shopping bag</div>
            <h1 class="text-3xl font-bold text-slate-900">{{ __('shop.cart.heading') }}</h1>
        </div>
        @if ($lines->isNotEmpty())
            <span class="badge bg-light text-dark border">
                @if ($qtyTotal === 1)
                    {{ __('shop.cart.items_one') }}
                @else
                    {{ __('shop.cart.items', ['count' => $qtyTotal]) }}
                @endif
            </span>
        @endif
    </div>
</section>

<div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">
    <div>
        @if ($lines->isEmpty())
            <div class="rounded-[2rem] border border-slate-200 bg-white px-6 py-14 text-center shadow-sm">
                    <i class="bi bi-cart3 text-5xl text-slate-300"></i>
                    <p class="mt-4 text-slate-500">{{ __('shop.cart.empty_title') }}</p>
                    <a href="{{ route('products.index') }}" class="btn btn-shop">{{ __('shop.cart.continue_shopping') }}</a>
            </div>
        @else
            <div class="overflow-hidden rounded-[2rem] border border-slate-200/80 bg-white shadow-sm">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr class="small text-secondary text-uppercase">
                                <th>{{ __('shop.cart.product_details') }}</th>
                                <th style="width: 160px;">{{ __('shop.cart.quantity') }}</th>
                                <th class="text-end" style="width: 120px;">{{ __('shop.cart.total') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($lines as $line)
                                @php
                                    $p = $line->product;
                                    $unitPrice = $line->variant ? $line->variant->finalPrice() : (float) $p->price;
                                    $lineTotal = $unitPrice * $line->quantity;
                                @endphp
                                <tr data-line-row>
                                    <td>
                                        <div class="flex gap-3">
                                            <a href="{{ route('products.show', $p->slug) }}" class="flex-shrink-0">
                                                <x-product-thumb :product="$p" class="h-[72px] w-[72px] rounded-xl object-cover" />
                                            </a>
                                            <div>
                                                <a href="{{ route('products.show', $p->slug) }}" class="font-semibold text-slate-900">{{ $p->localName() }}</a>
                                                <div class="small text-secondary">{{ $p->category->localName() }}</div>
                                                @if ($line->variant)
                                                    <div class="small text-muted mt-1">{{ $line->variant->optionSummary() }}</div>
                                                    <div class="small text-muted">{{ $line->variant->sku }}</div>
                                                @endif
                                                <div class="small text-muted mt-1">${{ number_format($unitPrice, 2) }} {{ __('shop.cart.each') }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <form method="post" action="{{ route('cart.update', $line) }}" class="inline-flex flex-wrap items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="quantity" value="{{ $line->quantity }}" min="1" max="{{ min(999, $line->variant?->stock ?? $p->quantity) }}" class="form-control form-control-sm" style="width: 72px;" data-price="{{ $unitPrice }}" data-qty-input>
                                            <button type="submit" class="btn btn-sm btn-outline-secondary">{{ __('shop.cart.update') }}</button>
                                        </form>
                                        <form method="post" action="{{ route('cart.remove', $line) }}" class="ms-1 inline" onsubmit="return confirm(@json(__('shop.cart.remove_confirm')));">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link btn-sm text-danger text-decoration-none p-0"><i class="bi bi-trash"></i> {{ __('shop.cart.remove') }}</button>
                                        </form>
                                    </td>
                                    <td class="text-end fw-semibold" data-line-total>${{ number_format($lineTotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-slate-200 px-6 py-4">
                    <div class="flex flex-wrap justify-between gap-2">
                    <a href="{{ route('products.index') }}" class="btn btn-link text-decoration-none px-0"><i class="bi bi-arrow-left"></i> {{ __('shop.cart.continue_shopping') }}</a>
                    <form method="post" action="{{ route('cart.clear') }}" onsubmit="return confirm(@json(__('shop.cart.clear_confirm')));">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">{{ __('shop.cart.clear_cart') }}</button>
                    </form>
                    </div>
                </div>
            </div>
        @endif

        @if ($recommendations->isNotEmpty())
            <section class="mt-10">
                <div class="mb-4 flex items-end justify-between gap-3">
                    <div>
                        <div class="mb-2 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Recommended</div>
                        <h2 class="text-lg font-bold text-slate-900">{{ __('shop.cart.also_like') }}</h2>
                        <p class="text-sm text-slate-500">{{ __('shop.cart.also_like_sub') }}</p>
                    </div>
                    <a href="{{ route('products.index') }}" class="text-sm font-semibold text-shop-primary-dark">{{ __('shop.cart.view_all') }}</a>
                </div>
                <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                    @foreach ($recommendations as $p)
                        <div>
                            <div class="overflow-hidden rounded-[1.5rem] border border-slate-200/80 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                                <a href="{{ route('products.show', $p->slug) }}" class="block bg-slate-100">
                                    <x-product-thumb :product="$p" class="h-[160px] w-full object-cover" />
                                </a>
                                <div class="p-4">
                                    <a href="{{ route('products.show', $p->slug) }}" class="text-sm font-semibold text-slate-900">{{ Str::limit($p->localName(), 36) }}</a>
                                    <div class="mt-1 text-sm font-bold text-shop-primary-dark">${{ number_format($p->price, 2) }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    <div>
        <div class="sticky-summary rounded-[2rem] border border-slate-200/80 bg-white p-6 shadow-sm">
                <h2 class="h6 fw-bold mb-3">{{ __('shop.cart.summary') }}</h2>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-secondary">{{ __('shop.cart.subtotal') }}</span>
                    <span data-subtotal>${{ number_format($subtotal, 2) }}</span>
                </div>
                @if ($discountPercent > 0)
                    <div class="d-flex justify-content-between small mb-2 text-success">
                        <span>{{ __('shop.cart.discount', ['percent' => $discountPercent]) }}</span>
                        <span data-discount-amount>- ${{ number_format($discountAmount, 2) }}</span>
                    </div>
                @endif
                <div class="d-flex justify-content-between small mb-3">
                    <span class="text-secondary">{{ __('shop.cart.discounted_total') }}</span>
                    <span data-discounted-total>${{ number_format($total, 2) }}</span>
                </div>
                <div class="my-4 border-t border-slate-200"></div>
                <form method="post" action="{{ route('cart.promo') }}" class="mb-3">
                    @csrf
                    <label class="form-label small fw-semibold">{{ __('shop.cart.promo_label') }}</label>
                    <div class="input-group input-group-sm">
                        <input type="text" name="promo_code" class="form-control" placeholder="{{ __('shop.cart.promo_placeholder') }}">
                        <button type="submit" class="btn btn-outline-secondary">{{ __('shop.cart.apply') }}</button>
                    </div>
                    <p class="small text-muted mt-1 mb-0">{!! __('shop.cart.promo_hint', ['code' => '<code>SAVE10</code>']) !!}</p>
                </form>
                <div class="mb-4 rounded-2xl bg-slate-50 px-4 py-4">
                    <div class="d-flex justify-content-between align-items-baseline">
                    <span class="fw-bold">{{ __('shop.cart.grand_total') }}</span>
                    <span class="h4 fw-bold text-shop mb-0" data-grand-total>${{ number_format($total, 2) }}</span>
                    </div>
                </div>
                @if ($lines->isNotEmpty())
                    <a href="{{ route('checkout.show') }}" class="btn btn-shop w-100 btn-lg mb-3">
                        <i class="bi bi-credit-card me-1"></i> {{ __('shop.cart.checkout') }}
                    </a>
                @endif
                <div class="grid grid-cols-3 gap-2 text-center text-xs text-slate-500">
                    <div><i class="bi bi-shield-check mb-1 block text-lg text-shop-primary-dark"></i>{{ __('shop.cart.secure') }}</div>
                    <div><i class="bi bi-arrow-return-left mb-1 block text-lg text-shop-primary-dark"></i>{{ __('shop.cart.returns') }}</div>
                    <div><i class="bi bi-truck mb-1 block text-lg text-shop-primary-dark"></i>{{ __('shop.cart.tracking') }}</div>
                </div>
        </div>
        <div class="mt-4 rounded-[2rem] border border-slate-200/80 bg-white p-6 shadow-sm">
                <h3 class="h6 fw-bold">{{ __('shop.cart.help_title') }}</h3>
                <p class="text-secondary mb-0 text-sm">{!! __('shop.cart.help_text', ['phone' => '<strong>(555) 010-0200</strong>']) !!}</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const qtyInputs = document.querySelectorAll('[data-qty-input]');
    if (qtyInputs.length) {
        const subtotalEl = document.querySelector('[data-subtotal]');
        const discountEl = document.querySelector('[data-discount-amount]');
        const discountedTotalEl = document.querySelector('[data-discounted-total]');
        const totalEl = document.querySelector('[data-grand-total]');
        const discountPercent = {{ (int) $discountPercent }};

        const money = (n) => `$${n.toFixed(2)}`;

        const recalc = () => {
            let subtotal = 0;
            qtyInputs.forEach((input) => {
                const price = parseFloat(input.dataset.price || '0');
                const qty = Math.max(1, parseInt(input.value || '1', 10));
                if (String(qty) !== input.value) input.value = qty;

                const lineTotal = price * qty;
                subtotal += lineTotal;

                const row = input.closest('[data-line-row]');
                const lineEl = row ? row.querySelector('[data-line-total]') : null;
                if (lineEl) lineEl.textContent = money(lineTotal);
            });

            const discountAmount = +(subtotal * (discountPercent / 100)).toFixed(2);
            const grand = +Math.max(0, subtotal - discountAmount).toFixed(2);

            if (subtotalEl) subtotalEl.textContent = money(subtotal);
            if (discountEl) discountEl.textContent = `- ${money(discountAmount)}`;
            if (discountedTotalEl) discountedTotalEl.textContent = money(grand);
            if (totalEl) totalEl.textContent = money(grand);
        };

        qtyInputs.forEach((input) => input.addEventListener('input', recalc));
    }
</script>
@endpush
