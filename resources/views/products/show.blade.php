@extends('layouts.shop')

@section('title', __('shop.product_show.title', ['name' => $product->localName(), 'brand' => __('shop.brand')]))

@push('styles')
<style>
    .pdp-main-img { border-radius: 1.5rem; max-height: 620px; width: 100%; object-fit: cover; background: #fff; }
    .pdp-thumb { width: 84px; height: 84px; object-fit: cover; border-radius: 1rem; cursor: pointer; border: 2px solid transparent; }
    .pdp-thumb.active, .pdp-thumb:hover { border-color: var(--shop-primary); }
    .pdp-image-wrap { position: relative; border-radius: 1.75rem; overflow: hidden; background: #fff; padding: 1.25rem; border: 1px solid #eef2f7; box-shadow: 0 18px 40px rgba(15,23,42,0.08); }
    .pdp-tint-overlay {
        position: absolute;
        inset: 0;
        background-color: transparent;
        opacity: 0.52;
        mix-blend-mode: multiply;
        pointer-events: none;
        mask-repeat: no-repeat;
        mask-size: cover;
        mask-position: center;
    }
    .pdp-thumb-wrap { position: relative; width: 84px; height: 84px; border-radius: 1rem; overflow: hidden; }
    .pdp-thumb-wrap .pdp-tint-overlay { border-radius: 1rem; }
    .pdp-color-btn { border: 1px solid #e2e8f0 !important; }
    .pdp-color-btn.active { border-color: var(--shop-primary) !important; box-shadow: 0 0 0 2px rgba(14,165,233,0.18); }
    .pdp-color-btn .color-swatch { width: 1.25rem; height: 1.25rem; }
    .pdp-option-btn {
        border: 1px solid #dbe4f0 !important;
        background: #fff !important;
        color: #0f172a !important;
        min-width: 3.5rem;
        min-height: 2.75rem;
        border-radius: 999px !important;
        font-weight: 600;
        padding-inline: 0.95rem;
        transition: all 0.18s ease;
    }
    .pdp-option-btn.active {
        border-color: var(--shop-primary) !important;
        color: var(--shop-primary-dark) !important;
        background: rgba(14,165,233,0.08) !important;
        box-shadow: 0 0 0 2px rgba(14,165,233,0.14);
    }
    .pdp-option-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
        text-decoration: line-through;
        box-shadow: none !important;
    }
    .pdp-option-group-note {
        font-size: 0.82rem;
        color: #94a3b8;
        min-height: 1.2rem;
        margin-top: 0.5rem;
    }
    .trust-tile { font-size: 0.8rem; color: #64748b; }
    .trust-tile i { font-size: 1.25rem; color: var(--shop-primary-dark); }
    .pdp-buy-box {
        border: 1px solid #eef2f7;
        border-radius: 1.75rem;
        padding: 1.5rem;
        background: #fff;
        box-shadow: 0 18px 40px rgba(15,23,42,0.08);
    }
    .pdp-section-title {
        font-size: clamp(1.9rem, 2.6vw, 3rem);
    }
    .pdp-related-card {
        transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }
    .pdp-related-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 40px rgba(15,23,42,0.10);
        border-color: #cbd5e1;
    }
</style>
@endpush

@section('content')
@php
    use App\Support\ColorMap;
    $isAdminViewer = auth()->check() && auth()->user()->isAdmin();
    $baseMainSrc = $product->imageUrl();
    $selectedColorValue = isset($colorValues) && $colorValues->isNotEmpty()
        ? ($colorValues->firstWhere('value', $product->color) ?? $colorValues->first())
        : null;
    $mainSrc = $selectedColorValue && filled($selectedColorValue->image) ? $selectedColorValue->imageUrl() : $baseMainSrc;
    $selectedColor = $selectedColorValue?->value ?? $product->color;
    $selectedHex = $selectedColorValue?->color_code ?: ($selectedColor ? ColorMap::hex($selectedColor) : 'transparent');
    $selectedLabel = $selectedColor ? ColorMap::label($selectedColor) : '';
    $defaultVariant = isset($variants) ? $variants->first() : null;
    $displayPrice = $defaultVariant ? $defaultVariant->finalPrice() : (float) $product->price;
    $displayOldPrice = $defaultVariant ? (float) ($defaultVariant->price > $displayPrice ? $defaultVariant->price : 0) : (float) ($product->old_price ?? 0);
    $nonColorAttributes = $product->attributes->filter(fn ($attribute) => $attribute->slug !== 'color')->values();
    $defaultVariantValueIds = $defaultVariant
        ? $defaultVariant->attributeValues->pluck('id')->map(fn ($id) => (int) $id)->all()
        : [];
@endphp

<nav aria-label="{{ __('shop.a11y.breadcrumb') }}" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('shop.product_show.breadcrumb_home') }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('products.index') }}">{{ __('shop.product_show.breadcrumb_shop') }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('categories.show', $product->category->slug) }}">{{ $product->category->localName() }}</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($product->localName(), 40) }}</li>
    </ol>
</nav>

<div class="grid gap-8 lg:mb-6 lg:grid-cols-2 lg:gap-10">
    <div>
        <div class="flex gap-3">
            <div class="hidden flex-col gap-3 md:flex">
                @for ($i = 0; $i < 4; $i++)
                    <div class="pdp-thumb-wrap">
                        <img src="{{ $mainSrc }}" alt="{{ $product->localName() }}" class="pdp-thumb {{ $i === 0 ? 'active' : '' }}" data-pdp-src="{{ $mainSrc }}">
                        <div
                            class="pdp-tint-overlay thumb-tint"
                            style="background-color: {{ $selectedHex }}; mask-image: url('{{ $mainSrc }}'); -webkit-mask-image: url('{{ $mainSrc }}');"
                        ></div>
                    </div>
                @endfor
            </div>
            <div class="flex-1 pdp-image-wrap">
                <img src="{{ $mainSrc }}" alt="{{ $product->localName() }}" class="pdp-main-img bg-light" id="pdpMain" referrerpolicy="no-referrer-when-downgrade">
                <div
                    id="pdpMainTint"
                    class="pdp-tint-overlay"
                    style="background-color: {{ $selectedHex }}; mask-image: url('{{ $mainSrc }}'); -webkit-mask-image: url('{{ $mainSrc }}');"
                ></div>
            </div>
        </div>
        <div class="mt-4 grid grid-cols-4 gap-3 md:hidden">
            @for ($i = 0; $i < 4; $i++)
                <div class="pdp-thumb-wrap w-full">
                    <img src="{{ $mainSrc }}" alt="{{ $product->localName() }}" class="pdp-thumb h-full w-full {{ $i === 0 ? 'active' : '' }}" data-pdp-src="{{ $mainSrc }}">
                    <div
                        class="pdp-tint-overlay thumb-tint"
                        style="background-color: {{ $selectedHex }}; mask-image: url('{{ $mainSrc }}'); -webkit-mask-image: url('{{ $mainSrc }}');"
                    ></div>
                </div>
            @endfor
        </div>
    </div>
    <div>
        <div class="mb-3 flex flex-wrap gap-2">
            @if ($product->featured)
                <span class="badge" style="background: var(--shop-primary);">{{ __('shop.product_show.best_seller') }}</span>
            @endif
            @if ($product->old_price)
                <span class="badge bg-danger">{{ __('shop.product_show.sale') }}</span>
            @endif
        </div>
        <div class="mb-3 flex items-center gap-2 text-amber-500">
            @for ($s = 1; $s <= 5; $s++)
                <i class="bi bi-star{{ $s <= 4 ? '-fill' : '' }}"></i>
            @endfor
            <span class="ms-1 text-sm text-slate-500">4.5 {{ __('shop.product_show.reviews_demo') }}</span>
        </div>
        <h1 class="pdp-section-title mb-4 font-bold text-slate-900">{{ $product->localName() }}</h1>
        <div class="mb-4">
            @if ($displayOldPrice > 0)
                <span class="me-2 text-lg text-slate-400 line-through" id="pdpOldPrice">${{ number_format($displayOldPrice, 2) }}</span>
            @endif
            <span class="text-4xl font-bold text-shop" id="pdpPrice">${{ number_format($displayPrice, 2) }}</span>
        </div>
        <p class="max-w-2xl text-base leading-8 text-slate-500">{{ Str::limit(strip_tags($product->localDescription()), 220) }}</p>

        <div class="pdp-buy-box my-6">
            @if (isset($colorValues) && $colorValues->isNotEmpty())
            <div class="mb-5 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <div class="mb-3 flex items-center justify-between gap-2">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">{{ __('shop.product_show.color') }}</span>
                </div>

                <div class="flex flex-wrap gap-2" id="pdpColorOptions">
                    @foreach ($colorValues as $colorValue)
                        @php
                            $colorName = $colorValue->value;
                            $hex = $colorValue->color_code ?: ColorMap::hex($colorName);
                            $label = ColorMap::label($colorName);
                            $imageSrc = filled($colorValue->image) ? $colorValue->imageUrl() : $baseMainSrc;
                            $matchingVariant = isset($variants)
                                ? $variants->first(fn ($variant) => $variant->attributeValues->contains('id', $colorValue->id))
                                : null;
                        @endphp
                        <button
                            type="button"
                            class="btn btn-light btn-sm p-0 pdp-color-btn {{ $colorName === $selectedColor ? 'active' : '' }}"
                            data-hex="{{ $hex }}"
                            data-label="{{ $label }}"
                            data-image-src="{{ $imageSrc }}"
                            data-mask-src="{{ $imageSrc }}"
                            data-variant-id="{{ $matchingVariant?->id }}"
                            data-value-id="{{ $colorValue->id }}"
                        >
                            <span class="color-swatch d-block" style="background: {{ $hex }};"></span>
                        </button>
                    @endforeach
                </div>

                <div class="mt-4 flex items-center gap-3">
                    <span class="inline-block h-11 w-11 shrink-0 rounded-full border shadow-sm" style="background-color: {{ $selectedHex }}; border-color:#e2e8f0 !important;"></span>
                    <span class="text-lg font-bold text-slate-900" id="pdpSelectedColorLabel">{{ $selectedLabel }}</span>
                </div>
            </div>
            @endif

            @if (($hasPurchasableStock ?? ($product->quantity > 0)))
                @auth
                <div class="mb-4 flex flex-wrap items-end gap-3">
                    <form method="post" action="{{ route('cart.add') }}" class="flex flex-wrap items-end gap-3">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        @if (isset($variants) && $variants->isNotEmpty())
                            <input type="hidden" name="product_variant_id" id="selectedVariantId" value="{{ $defaultVariant?->id }}">
                            <div class="w-full {{ $isAdminViewer ? '' : 'hidden' }}">
                                <label class="form-label text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">{{ __('shop.product_show.variant') }}</label>
                                <select id="variantSelect" class="form-select" style="max-width: 460px;">
                                    @foreach ($variants as $variant)
                                        @php
                                            $vFinal = $variant->finalPrice();
                                            $vLabel = $variant->optionSummary();
                                            $variantValueIds = $variant->attributeValues->pluck('id')->map(fn ($id) => (int) $id)->all();
                                        @endphp
                                        <option
                                            value="{{ $variant->id }}"
                                            data-price="{{ number_format($vFinal, 2, '.', '') }}"
                                            data-old-price="{{ number_format((float) $variant->price, 2, '.', '') }}"
                                            data-stock="{{ $variant->stock }}"
                                            data-value-ids="{{ implode(',', $variantValueIds) }}"
                                        >
                                            {{ $vLabel !== '' ? $vLabel : $variant->sku }} - ${{ number_format($vFinal, 2) }} ({{ __('shop.product_show.stock') }}: {{ $variant->stock }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @if (! $isAdminViewer && $nonColorAttributes->isNotEmpty())
                                <div class="w-full">
                                    @foreach ($nonColorAttributes as $attribute)
                                        <div class="mb-4">
                                            <label class="form-label text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">{{ $attribute->localName() }}</label>
                                            <div class="flex flex-wrap gap-2">
                                                @foreach ($product->attributeValues->where('attribute_id', $attribute->id) as $value)
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm pdp-option-btn js-pdp-option-btn {{ in_array($value->id, $defaultVariantValueIds, true) ? 'active' : '' }}"
                                                        data-attribute-id="{{ $attribute->id }}"
                                                        data-value-id="{{ $value->id }}"
                                                    >
                                                        {{ $value->value }}
                                                    </button>
                                                @endforeach
                                            </div>
                                            <div class="pdp-option-group-note js-pdp-option-group-note" data-attribute-id="{{ $attribute->id }}"></div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @endif
                        <div>
                            <label class="form-label text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">{{ __('shop.product_show.qty') }}</label>
                            <input type="number" name="quantity" id="pdpQty" value="1" min="1" max="{{ min(999, $defaultVariant?->stock ?? $product->quantity) }}" class="form-control" style="width: 110px;">
                        </div>
                        <button type="submit" class="btn btn-shop btn-lg px-4">
                            <i class="bi bi-cart-plus"></i> {{ __('shop.product_show.add_to_cart') }}
                        </button>
                    </form>
                    @php
                        $isFavorite = auth()->check() && in_array($product->id, $favoriteIds ?? [], true);
                    @endphp
                    <form method="post" action="{{ $isFavorite ? route('favorites.destroy', $product) : route('favorites.store', $product) }}">
                        @csrf
                        @if ($isFavorite)
                            @method('DELETE')
                        @endif
                        <button type="submit" class="btn btn-outline-secondary btn-lg" title="{{ $isFavorite ? __('shop.favorites.remove') : __('shop.favorites.add') }}">
                            <i class="bi {{ $isFavorite ? 'bi-heart-fill text-danger' : 'bi-heart' }}"></i>
                        </button>
                    </form>
                    <button type="button" class="btn btn-outline-secondary btn-lg" title="{{ __('shop.product_show.share_demo') }}"><i class="bi bi-share"></i></button>
                </div>
                @else
                <div class="mb-3 flex flex-wrap gap-2">
                    <a href="{{ route('login') }}" class="btn btn-shop btn-lg px-4">{{ __('shop.product_show.login_to_cart') }}</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-shop btn-lg">{{ __('shop.product_show.create_account') }}</a>
                </div>
                @endauth
            @else
            <div class="alert alert-warning">{{ __('shop.product_show.out_of_stock') }}</div>
            @endif

            <div class="grid grid-cols-2 gap-4 trust-tile">
                <div><div class="flex items-start gap-2"><i class="bi bi-truck"></i><span>{{ __('shop.product_show.free_shipping') }}</span></div></div>
                <div><div class="flex items-start gap-2"><i class="bi bi-award"></i><span>{{ __('shop.product_show.quality') }}</span></div></div>
                <div><div class="flex items-start gap-2"><i class="bi bi-arrow-return-left"></i><span>{{ __('shop.product_show.returns') }}</span></div></div>
                <div><div class="flex items-start gap-2"><i class="bi bi-patch-check"></i><span>{{ __('shop.product_show.authentic') }}</span></div></div>
            </div>
        </div>
    </div>
</div>

<ul class="nav nav-tabs mb-4" id="pdpTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-desc" type="button">{{ __('shop.product_show.tab_description') }}</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-spec" type="button">{{ __('shop.product_show.tab_specs') }}</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-rev" type="button">{{ __('shop.product_show.tab_reviews') }}</button>
    </li>
</ul>
<div class="tab-content mb-6 rounded-b-[1.75rem] rounded-tr-[1.75rem] border border-slate-200 bg-white p-6 shadow-sm">
    <div class="tab-pane show active" id="tab-desc">
        <h3 class="mb-3 text-lg font-bold text-slate-900">{{ __('shop.product_show.about') }}</h3>
        <div class="leading-8 text-slate-500">{!! nl2br(e($product->localDescription())) !!}</div>
    </div>
    <div class="tab-pane" id="tab-spec">
        <table class="table table-sm mb-0">
            <tbody>
                <tr><th class="w-25">{{ __('shop.product_show.sku') }}</th><td>{{ $product->slug }}</td></tr>
                <tr><th>{{ __('shop.product_show.category') }}</th><td>{{ $product->category->localName() }}</td></tr>
                <tr><th>{{ __('shop.product_show.stock') }}</th><td>{{ $product->quantity }}</td></tr>
                @if ($selectedColor)
                    <tr><th>{{ __('shop.product_show.color') }}</th><td><span id="pdpColorValue">{{ $selectedLabel }}</span></td></tr>
                @endif
            </tbody>
        </table>
    </div>
    <div class="tab-pane" id="tab-rev">
        <p class="mb-0 text-slate-500">{{ __('shop.product_show.reviews_empty') }}</p>
    </div>
</div>

@if ($related->isNotEmpty())
<section class="mb-8">
    <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <div class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">You may also like</div>
            <h2 class="mt-2 text-2xl font-bold text-slate-900">{{ __('shop.product_show.you_may_like') }}</h2>
        </div>
        <a href="{{ route('categories.show', $product->category->slug) }}" class="text-sm font-semibold text-shop">{{ __('shop.product_show.view_category') }}</a>
    </div>
    <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
        @foreach ($related as $p)
            <div>
                <div class="pdp-related-card overflow-hidden rounded-[1.5rem] border border-slate-200/80 bg-white shadow-sm">
                    <a href="{{ route('products.show', $p->slug) }}" class="block bg-slate-100">
                        <x-product-thumb :product="$p" class="h-[200px] w-full object-cover" />
                    </a>
                    <div class="p-4">
                        <div class="mb-1 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-400">{{ $p->category->localName() }}</div>
                        <a href="{{ route('products.show', $p->slug) }}" class="text-sm font-semibold text-slate-900">{{ $p->localName() }}</a>
                        <div class="mt-2 font-bold text-shop">${{ number_format($p->price, 2) }}</div>
                        <x-product-color-swatch :product="$p" class="mt-2" />
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

<section class="newsletter-band mb-2 rounded-[2rem] px-6 py-8 md:px-10 md:py-10">
    <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr] lg:items-center">
        <div>
            <div class="text-[11px] font-semibold uppercase tracking-[0.24em] text-white/50">Members club</div>
            <h2 class="mt-2 text-xl font-bold">{{ __('shop.product_show.newsletter_title') }}</h2>
            <p class="mt-2 text-sm text-white/75">{{ __('shop.product_show.newsletter_sub') }}</p>
        </div>
        <div>
            <form class="flex flex-col gap-3 sm:flex-row" method="POST" action="{{ route('newsletter.subscribe') }}">
                @csrf
                <input type="hidden" name="source" value="product">
                <input type="email" name="email" value="{{ old('source') === 'product' ? old('email') : '' }}" class="w-full rounded-full border border-white/20 bg-white/10 px-4 py-3 text-white placeholder:text-white/60 focus:border-white/30 focus:outline-none" placeholder="{{ __('shop.home.email_placeholder') }}" required>
                <button type="submit" class="btn btn-light whitespace-nowrap">{{ __('shop.product_show.subscribe') }}</button>
            </form>
            @if (session('newsletter_source') === 'product' && session('newsletter_success'))
                <p class="mt-3 text-sm text-emerald-200">{{ session('newsletter_success') }}</p>
            @endif
            @if (old('source') === 'product')
                @error('email')
                    <p class="mt-3 text-sm text-red-200">{{ $message }}</p>
                @enderror
            @endif
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.pdp-thumb').forEach((thumb) => {
        thumb.addEventListener('click', () => {
            const src = thumb.getAttribute('data-pdp-src');
            const main = document.getElementById('pdpMain');
            if (src && main) main.src = src;
            document.querySelectorAll('.pdp-thumb').forEach((t) => t.classList.remove('active'));
            thumb.classList.add('active');
        });
    });

    const colorBtns = document.querySelectorAll('.pdp-color-btn');
    const main = document.getElementById('pdpMain');
    const mainTint = document.getElementById('pdpMainTint');
    const thumbTints = document.querySelectorAll('.thumb-tint');
    const thumbs = document.querySelectorAll('.pdp-thumb');
    const labelEl = document.getElementById('pdpSelectedColorLabel');
    const valueEl = document.getElementById('pdpColorValue');
    const variantSelect = document.getElementById('variantSelect');
    const selectedVariantIdInput = document.getElementById('selectedVariantId');
    const priceEl = document.getElementById('pdpPrice');
    const oldPriceEl = document.getElementById('pdpOldPrice');
    const qtyEl = document.getElementById('pdpQty');
    const optionBtns = document.querySelectorAll('.js-pdp-option-btn');
    const optionGroupNotes = document.querySelectorAll('.js-pdp-option-group-note');
    const variantOptions = variantSelect ? Array.from(variantSelect.options).map((option) => ({
        id: option.value,
        stock: parseInt(option.getAttribute('data-stock') || '0', 10),
        valueIds: (option.getAttribute('data-value-ids') || '')
            .split(',')
            .map((value) => value.trim())
            .filter(Boolean),
    })) : [];
    const unavailableText = @json(__('shop.product_show.option_unavailable'));

    const getSelectedColorValueId = () =>
        document.querySelector('.pdp-color-btn.active')?.getAttribute('data-value-id') || null;

    const getSelectedOptionValueIds = () =>
        Array.from(document.querySelectorAll('.js-pdp-option-btn.active'))
            .map((btn) => btn.getAttribute('data-value-id'))
            .filter(Boolean);

    const refreshOptionAvailability = () => {
        if (!variantOptions.length || !optionBtns.length) {
            return;
        }

        const selectedColorValueId = getSelectedColorValueId();
        const selectedOptionButtons = Array.from(document.querySelectorAll('.js-pdp-option-btn.active'));

        optionBtns.forEach((btn) => {
            const valueId = btn.getAttribute('data-value-id');
            const attributeId = btn.getAttribute('data-attribute-id');

            const baseSelectedIds = selectedOptionButtons
                .filter((activeBtn) => activeBtn.getAttribute('data-attribute-id') !== attributeId)
                .map((activeBtn) => activeBtn.getAttribute('data-value-id'))
                .filter(Boolean);

            if (selectedColorValueId) {
                baseSelectedIds.push(selectedColorValueId);
            }
            if (valueId) {
                baseSelectedIds.push(valueId);
            }

            const isAvailable = variantOptions.some((variant) =>
                variant.stock > 0 && baseSelectedIds.every((selectedId) => variant.valueIds.includes(selectedId))
            );

            btn.disabled = !isAvailable;
            if (!isAvailable) {
                btn.classList.remove('active');
            }
        });

        optionGroupNotes.forEach((note) => {
            const attributeId = note.getAttribute('data-attribute-id');
            const groupButtons = Array.from(optionBtns).filter((btn) => btn.getAttribute('data-attribute-id') === attributeId);
            const disabledCount = groupButtons.filter((btn) => btn.disabled).length;
            note.textContent = disabledCount > 0 ? unavailableText : '';
        });
    };

    const syncVariantFromOptionButtons = () => {
        if (!variantSelect) {
            return false;
        }

        const selectedValueIds = getSelectedOptionValueIds();
        const selectedColorValueId = getSelectedColorValueId();
        if (selectedColorValueId) {
            selectedValueIds.unshift(selectedColorValueId);
        }

        const matchingOption = variantOptions.find((variant) =>
            variant.stock > 0 && selectedValueIds.every((valueId) => variant.valueIds.includes(valueId))
        );

        if (matchingOption) {
            variantSelect.value = matchingOption.id;
            variantSelect.dispatchEvent(new Event('change'));
            return true;
        }

        return false;
    };

    if (colorBtns.length && mainTint) {
        colorBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const hex = btn.getAttribute('data-hex');
                const label = btn.getAttribute('data-label');
                const imageSrc = btn.getAttribute('data-image-src');
                const maskSrc = btn.getAttribute('data-mask-src');
                const variantId = btn.getAttribute('data-variant-id');

                if (hex) {
                    mainTint.style.backgroundColor = hex;
                    thumbTints.forEach((t) => { t.style.backgroundColor = hex; });
                }
                if (imageSrc && main) {
                    main.src = imageSrc;
                    mainTint.style.maskImage = `url('${maskSrc || imageSrc}')`;
                    mainTint.style.webkitMaskImage = `url('${maskSrc || imageSrc}')`;
                    thumbs.forEach((thumb, index) => {
                        thumb.src = imageSrc;
                        thumb.setAttribute('data-pdp-src', imageSrc);
                        thumb.classList.toggle('active', index === 0);
                    });
                    thumbTints.forEach((t) => {
                        t.style.maskImage = `url('${maskSrc || imageSrc}')`;
                        t.style.webkitMaskImage = `url('${maskSrc || imageSrc}')`;
                    });
                }
                if (label) {
                    if (labelEl) labelEl.textContent = label;
                    if (valueEl) valueEl.textContent = label;
                }
                if (variantSelect && variantId) {
                    const matchingOption = Array.from(variantSelect.options).find((option) => option.value === variantId);
                    if (matchingOption) {
                        variantSelect.value = variantId;
                        variantSelect.dispatchEvent(new Event('change'));
                    }
                }

                colorBtns.forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                refreshOptionAvailability();
                syncVariantFromOptionButtons();
            });
        });
    }

    optionBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            if (btn.disabled) {
                return;
            }

            const attributeId = btn.getAttribute('data-attribute-id');

            optionBtns.forEach((optionBtn) => {
                if (optionBtn.getAttribute('data-attribute-id') === attributeId) {
                    optionBtn.classList.remove('active');
                }
            });

            btn.classList.add('active');
            refreshOptionAvailability();
            syncVariantFromOptionButtons();
        });
    });

    if (variantSelect && selectedVariantIdInput) {
        const applyVariant = () => {
            const option = variantSelect.options[variantSelect.selectedIndex];
            if (!option) return;

            selectedVariantIdInput.value = option.value;

            const price = parseFloat(option.getAttribute('data-price') || '0');
            const oldPrice = parseFloat(option.getAttribute('data-old-price') || '0');
            const stock = parseInt(option.getAttribute('data-stock') || '0', 10);

            if (priceEl) priceEl.textContent = `$${price.toFixed(2)}`;
            if (oldPriceEl) {
                if (oldPrice > price) {
                    oldPriceEl.textContent = `$${oldPrice.toFixed(2)}`;
                    oldPriceEl.classList.remove('d-none');
                } else {
                    oldPriceEl.classList.add('d-none');
                }
            }
            if (qtyEl) {
                const max = Math.max(1, Math.min(999, stock));
                qtyEl.max = String(max);
                if (parseInt(qtyEl.value || '1', 10) > max) {
                    qtyEl.value = String(max);
                }
            }

            const selectedIds = (option.getAttribute('data-value-ids') || '')
                .split(',')
                .map((value) => value.trim())
                .filter(Boolean);

            optionBtns.forEach((btn) => {
                const valueId = btn.getAttribute('data-value-id');
                btn.classList.toggle('active', !!valueId && selectedIds.includes(valueId));
            });

            refreshOptionAvailability();
        };

        variantSelect.addEventListener('change', applyVariant);
        applyVariant();
    }
</script>
@endpush
