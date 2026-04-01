@extends('layouts.shop')

@section('title', __('shop.products.title', ['brand' => __('shop.brand')]))

@push('styles')
<style>
    .filter-card { border-radius: 1.5rem; }
    .shop-product-card { display: flex; flex-direction: column; transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease; }
    .product-grid-view .product-card-img { height: 280px; }
    .product-list-view .shop-product-card { flex-direction: row; align-items: stretch; }
    .product-list-view .product-card-img-wrap { width: 240px; flex-shrink: 0; }
    .product-list-view .product-card-img { height: 100%; min-height: 220px; }
    .product-list-view .row-cols-2 > * { width: 100%; }
    .shop-product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 40px rgba(15,23,42,0.10);
        border-color: #cbd5e1;
    }
    .listing-hero {
        position: relative;
        overflow: hidden;
    }
    .listing-hero::after {
        content: "";
        position: absolute;
        inset-inline-end: -6rem;
        inset-block-start: -5rem;
        width: 16rem;
        height: 16rem;
        border-radius: 999px;
        background: radial-gradient(circle, rgba(15,23,42,0.08), transparent 68%);
        pointer-events: none;
    }
    .listing-hero > * {
        position: relative;
        z-index: 1;
    }
    .filter-section + .filter-section {
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px solid #e2e8f0;
    }
    .listing-metric {
        border-radius: 1.25rem;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        padding: 1rem;
    }
    html.dark .listing-hero {
        background: linear-gradient(135deg, #111827, #0f172a);
        border-color: rgba(71, 85, 105, 0.7);
        box-shadow: 0 18px 42px rgba(2, 6, 23, 0.3);
    }
    html.dark .listing-hero::after {
        background: radial-gradient(circle, rgba(148,163,184,0.12), transparent 68%);
    }
    html.dark .listing-metric {
        border-color: rgba(71, 85, 105, 0.7);
        background: rgba(15, 23, 42, 0.92);
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.02);
    }
</style>
@endpush

@section('content')
@php
    $sort = request('sort', 'newest');
    $qParams = request()->except('page');
    $listingRoute = ($recentlyAddedOnly ?? false) ? route('products.recent') : route('products.index');
    $activeFilterCount = count(array_filter([
        request('price_min'),
        request('price_max'),
        request()->boolean('in_stock'),
        request()->boolean('recently_added'),
    ])) + count($selectedCategories) + count((array) request('colors', []));
@endphp

<nav aria-label="{{ __('shop.a11y.breadcrumb') }}" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="hover:text-shop">{{ __('shop.products.breadcrumb_home') }}</a></li>
        <li class="breadcrumb-item text-slate-900">{{ __('shop.products.breadcrumb_shop') }}</li>
    </ol>
</nav>

<section class="listing-hero mb-8 rounded-[2rem] border border-slate-200/80 bg-white px-6 py-8 shadow-sm sm:px-8">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <div class="mb-2 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Shop collection</div>
            <h1 class="text-3xl font-bold text-slate-900">{{ ($recentlyAddedOnly ?? false) ? __('shop.products.recent_heading') : __('shop.products.heading') }}</h1>
            <p class="mt-2 max-w-2xl text-slate-500">{{ ($recentlyAddedOnly ?? false) ? __('shop.products.recent_subheading') : __('shop.products.subheading') }}</p>
        </div>
        @if (! ($recentlyAddedOnly ?? false))
            <a href="{{ route('products.recent') }}" class="btn btn-outline-shop">{{ __('shop.products.recently_added_page') }}</a>
        @endif
    </div>
    <div class="mt-6 grid gap-3 sm:grid-cols-3">
        <div class="listing-metric">
            <div class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Products</div>
            <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($products->total()) }}</div>
        </div>
        <div class="listing-metric">
            <div class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Collections</div>
            <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($categories->count()) }}</div>
        </div>
        <div class="listing-metric">
            <div class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Active filters</div>
            <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($activeFilterCount) }}</div>
        </div>
    </div>
</section>

<div class="grid gap-6 lg:grid-cols-[300px_minmax(0,1fr)]">
    <aside>
        <form method="get" action="{{ $listingRoute }}" id="filterForm" class="rounded-[2rem] border border-slate-200/80 bg-white p-6 shadow-sm lg:sticky lg:top-24">
                @if (request('q'))
                    <input type="hidden" name="q" value="{{ request('q') }}">
                @endif
                @if (request('sort'))
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif

                <div class="mb-5 flex items-center justify-between">
                    <span class="text-base font-bold text-slate-900">{{ __('shop.products.filters') }}</span>
                    <a href="{{ $listingRoute }}" class="text-sm font-semibold text-shop-primary-dark">{{ __('shop.products.reset') }}</a>
                </div>

                <div class="filter-section mt-0 border-0 pt-0">
                <h6 class="mb-3 text-[11px] font-bold uppercase tracking-[0.24em] text-slate-400">{{ __('shop.products.categories') }}</h6>
                <div class="mb-1">
                    @foreach ($categories as $category)
                        <label class="mb-2 flex items-center gap-2 rounded-xl px-2 py-2 hover:bg-slate-50">
                            <input class="form-check-input" type="checkbox" name="categories[]" value="{{ $category->slug }}"
                                   id="cat-{{ $category->id }}"
                                   @checked(in_array($category->slug, $selectedCategories, true))>
                            <span class="text-sm text-slate-700">{{ $category->localName() }}</span>
                        </label>
                    @endforeach
                </div>
                </div>

                <div class="filter-section">
                <h6 class="mb-3 text-[11px] font-bold uppercase tracking-[0.24em] text-slate-400">{{ __('shop.products.price') }}</h6>
                <div class="mb-4 grid grid-cols-2 gap-2">
                    <div>
                        <input type="number" step="0.01" min="0" name="price_min" value="{{ request('price_min') }}" class="form-control form-control-sm" placeholder="{{ __('shop.products.min') }}">
                    </div>
                    <div>
                        <input type="number" step="0.01" min="0" name="price_max" value="{{ request('price_max') }}" class="form-control form-control-sm" placeholder="{{ __('shop.products.max') }}">
                    </div>
                </div>
                </div>

                @if ($colorOptions->isNotEmpty())
                    <div class="filter-section">
                    <h6 class="mb-3 text-[11px] font-bold uppercase tracking-[0.24em] text-slate-400">{{ __('shop.products.color') }}</h6>
                    <div class="mb-4 flex flex-wrap gap-3">
                        @foreach ($colorOptions as $color)
                            @php
                                $hex = \App\Support\ColorMap::hex((string) $color);
                                $colorLabel = \App\Support\ColorMap::label((string) $color);
                            @endphp
                            <label class="inline-flex flex-col items-center gap-1 text-xs text-slate-500">
                                <input type="checkbox" name="colors[]" value="{{ $color }}" class="form-check-input m-0"
                                       @checked(in_array($color, (array) request('colors', []), true))>
                                <span class="color-swatch block" style="background: {{ $hex }}" title="{{ $colorLabel }}"></span>
                                <span style="max-width: 4rem; overflow: hidden; text-overflow: ellipsis;">{{ $colorLabel }}</span>
                            </label>
                        @endforeach
                    </div>
                    </div>
                @endif

                <div class="filter-section">
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="in_stock" value="1" id="inStock" @checked(request()->boolean('in_stock'))>
                    <label class="form-check-label" for="inStock">{{ __('shop.products.in_stock_only') }}</label>
                </div>

                @if (! ($recentlyAddedOnly ?? false))
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="recently_added" value="1" id="recentlyAdded" @checked(request()->boolean('recently_added'))>
                        <label class="form-check-label" for="recentlyAdded">{{ __('shop.products.recently_added_filter') }}</label>
                    </div>
                @endif
                </div>

                <div class="filter-section">
                    <button type="submit" class="btn btn-shop w-full">{{ __('shop.products.apply_filters') }}</button>
                </div>
        </form>
    </aside>

    <div>
        <div class="mb-5 rounded-[2rem] border border-slate-200/80 bg-white p-4 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="text-sm text-slate-500">
                    {{ __('shop.products.showing', ['from' => $products->firstItem() ?? 0, 'to' => $products->lastItem() ?? 0, 'total' => $products->total()]) }}
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <div class="inline-flex rounded-full border border-slate-200 bg-slate-50 p-1" role="group" aria-label="{{ __('shop.a11y.view_mode') }}">
                        <button type="button" class="btn btn-outline-secondary active" id="btnGrid" title="{{ __('shop.products.view_grid') }}"><i class="bi bi-grid-3x3-gap"></i></button>
                        <button type="button" class="btn btn-outline-secondary" id="btnList" title="{{ __('shop.products.view_list') }}"><i class="bi bi-list-ul"></i></button>
                    </div>
                    <form method="get" class="flex items-center gap-2">
                        @foreach ($qParams as $key => $val)
                            @if ($key !== 'sort' && $key !== 'page')
                                @if (is_array($val))
                                    @foreach ($val as $v)
                                        <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                                    @endforeach
                                @else
                                    <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                                @endif
                            @endif
                        @endforeach
                        <label class="text-sm text-slate-500">{{ __('shop.products.sort') }}</label>
                        <select name="sort" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                            <option value="newest" @selected($sort === 'newest')>{{ __('shop.products.sort_newest') }}</option>
                            <option value="price_asc" @selected($sort === 'price_asc')>{{ __('shop.products.sort_price_asc') }}</option>
                            <option value="price_desc" @selected($sort === 'price_desc')>{{ __('shop.products.sort_price_desc') }}</option>
                            <option value="name" @selected($sort === 'name')>{{ __('shop.products.sort_name') }}</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>

        <div id="productContainer" class="grid grid-cols-2 gap-4 md:grid-cols-3 product-grid-view">
            @forelse ($products as $product)
                <div>
                    @php $isRecentlyAdded = $product->created_at && $product->created_at->greaterThanOrEqualTo(now()->subDays(30)); @endphp
                    <div class="shop-product-card overflow-hidden rounded-[1.5rem] border border-slate-200/80 bg-white shadow-sm">
                        <div class="relative">
                            @if ($product->old_price)
                                <span class="absolute end-3 top-3 rounded-full bg-red-500 px-2.5 py-1 text-xs font-semibold text-white">{{ __('shop.home.sale') }}</span>
                            @elseif ($isRecentlyAdded)
                                <span class="absolute end-3 top-3 rounded-full bg-emerald-500 px-2.5 py-1 text-xs font-semibold text-white">{{ __('shop.home.new_badge') }}</span>
                            @endif
                            @auth
                                @php $isFavorite = in_array($product->id, $favoriteIds ?? [], true); @endphp
                                <div class="absolute start-3 top-3 z-10">
                                    <form method="POST" action="{{ $isFavorite ? route('favorites.destroy', $product) : route('favorites.store', $product) }}">
                                        @csrf
                                        @if ($isFavorite)
                                            @method('DELETE')
                                        @endif
                                        <button type="submit" class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/90 text-slate-700 shadow-sm backdrop-blur" title="{{ $isFavorite ? __('shop.favorites.remove') : __('shop.favorites.add') }}">
                                            <i class="bi {{ $isFavorite ? 'bi-heart-fill text-danger' : 'bi-heart' }}"></i>
                                        </button>
                                    </form>
                                </div>
                            @endauth
                            <a href="{{ route('products.show', $product->slug) }}" class="block bg-slate-100 product-card-img-wrap">
                                <x-product-thumb :product="$product" class="product-card-img w-full object-cover" />
                            </a>
                        </div>
                        <div class="p-4">
                            <div class="mb-2 flex items-center justify-between gap-2">
                                <div class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">{{ $product->category->localName() }}</div>
                                <div class="flex items-center gap-1 text-xs text-amber-500">
                                    <i class="bi bi-star-fill"></i>
                                    <span>4.8</span>
                                </div>
                            </div>
                            <a href="{{ route('products.show', $product->slug) }}" class="block font-semibold text-slate-900">{{ $product->localName() }}</a>
                            <p class="mt-2 text-sm leading-6 text-slate-500">{{ \Illuminate\Support\Str::limit(strip_tags($product->localDescription()), 78) }}</p>
                            <div class="mt-3 flex items-center justify-between gap-3">
                                <span class="font-bold text-shop-primary-dark">${{ number_format($product->price, 2) }}</span>
                                @if ($product->old_price)
                                    <span class="ms-2 text-sm text-slate-400 line-through">${{ number_format($product->old_price, 2) }}</span>
                                @endif
                                <a href="{{ route('products.show', $product->slug) }}" class="text-sm font-semibold text-shop-primary-dark">View</a>
                            </div>
                            <x-product-color-swatch :product="$product" class="mt-2" />
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <div class="alert alert-light">{{ __('shop.products.no_results') }}</div>
                </div>
            @endforelse
        </div>

        <div class="mt-8 flex justify-center">
            {{ $products->links() }}
        </div>

        <section class="mt-10 rounded-[2rem] border border-slate-200/80 bg-white p-6 text-center shadow-sm">
            <h2 class="text-lg font-bold text-slate-900">{{ __('shop.products.cant_find_title') }}</h2>
            <p class="mt-2 text-sm text-slate-500">{{ __('shop.products.cant_find_text') }}</p>
            <a href="{{ $listingRoute }}" class="btn btn-outline-shop btn-sm me-2">{{ __('shop.products.reset_shop') }}</a>
            <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">{{ __('shop.products.back_home') }}</a>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const container = document.getElementById('productContainer');
    const btnGrid = document.getElementById('btnGrid');
    const btnList = document.getElementById('btnList');
    if (container && btnGrid && btnList) {
        btnGrid.addEventListener('click', () => {
            container.classList.remove('product-list-view');
            container.classList.add('product-grid-view');
            btnGrid.classList.add('active');
            btnList.classList.remove('active');
        });
        btnList.addEventListener('click', () => {
            container.classList.remove('product-grid-view');
            container.classList.add('product-list-view');
            btnList.classList.add('active');
            btnGrid.classList.remove('active');
        });
    }
</script>
@endpush
