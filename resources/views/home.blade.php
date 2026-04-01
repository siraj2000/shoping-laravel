@extends('layouts.shop')

@section('title', __('shop.home.title', ['brand' => __('shop.brand')]))

@push('styles')
<style>
    .hero-home {
        min-height: 600px;
        border-radius: 2rem;
        padding: 4rem;
        background-size: cover;
        background-position: center;
        position: relative;
        overflow: hidden;
        box-shadow: 0 30px 80px rgba(15, 23, 42, 0.14);
    }
    .hero-home::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(96deg, rgba(15,23,42,0.90), rgba(15,23,42,0.58) 42%, rgba(15,23,42,0.18));
    }
    .hero-home::after {
        content: "";
        position: absolute;
        inset-inline-end: -8%;
        inset-block-end: -18%;
        width: 360px;
        height: 360px;
        border-radius: 999px;
        background: radial-gradient(circle, rgba(255,255,255,0.16), transparent 68%);
        pointer-events: none;
    }
    .home-editorial-card {
        position: relative;
        overflow: hidden;
        border-radius: 1.75rem;
        min-height: 360px;
    }
    .home-editorial-card::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(15,23,42,0.04), rgba(15,23,42,0.68));
    }
    .home-editorial-card > * {
        position: relative;
        z-index: 1;
    }
    .category-circle {
        width: 100%;
        height: 220px;
        border-radius: 1.5rem;
        object-fit: cover;
        border: 1px solid #eef2f7;
        box-shadow: 0 10px 25px rgba(15,23,42,0.08);
        background: #fff;
    }
    .value-icon {
        width: 48px;
        height: 48px;
        border-radius: 999px;
        background: #f1f5f9;
        color: #0f172a;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }
    .product-card-home {
        transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        border-radius: 1.5rem;
    }
    .product-card-home:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 40px rgba(15,23,42,0.10) !important;
    }
    .home-product-image {
        height: 240px;
    }
    .home-mini-stat {
        border-radius: 1.25rem;
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.12);
        backdrop-filter: blur(16px);
    }
    .home-collection-card {
        border-radius: 1.5rem;
        overflow: hidden;
    }
    .section-eyebrow {
        color: #64748b;
        font-size: 0.78rem;
        letter-spacing: 0.24em;
        text-transform: uppercase;
        font-weight: 700;
    }
    .home-section-title {
        font-size: clamp(1.95rem, 2.4vw, 2.8rem);
    }
</style>
@endpush

@section('content')
@php
    $featuredCount = $featuredProducts->count();
    $collectionCount = $categories->count();
    $latestCount = $latestProducts->count();
@endphp

<section class="hero-home relative mb-14 flex min-h-[600px] items-end overflow-hidden rounded-[2rem] px-8 py-12 text-white lg:px-12">
    <div class="relative z-10 grid w-full gap-10 lg:grid-cols-[minmax(0,1fr)_360px] lg:items-end">
        <div class="max-w-3xl">
            <p class="mb-4 text-xs font-semibold uppercase tracking-[0.35em] text-white/70">{{ __('shop.home.hero_kicker') }}</p>
            <h1 class="text-4xl font-bold leading-tight sm:text-5xl lg:text-6xl">{{ __('shop.home.hero_title') }}</h1>
            <p class="mt-5 max-w-2xl text-lg leading-8 text-white/80">{{ __('shop.home.hero_text') }}</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('products.index') }}" class="btn btn-light btn-lg px-6">{{ __('shop.home.shop_now') }}</a>
                <a href="{{ route('products.index') }}#categories" class="btn btn-outline-light btn-lg px-6">{{ __('shop.home.view_categories') }}</a>
            </div>
            <div class="mt-10 grid gap-3 sm:grid-cols-3">
                <div class="home-mini-stat px-4 py-4">
                    <div class="text-[11px] uppercase tracking-[0.24em] text-white/55">Collections</div>
                    <div class="mt-2 text-2xl font-bold">{{ $collectionCount }}</div>
                </div>
                <div class="home-mini-stat px-4 py-4">
                    <div class="text-[11px] uppercase tracking-[0.24em] text-white/55">Featured</div>
                    <div class="mt-2 text-2xl font-bold">{{ $featuredCount }}</div>
                </div>
                <div class="home-mini-stat px-4 py-4">
                    <div class="text-[11px] uppercase tracking-[0.24em] text-white/55">New arrivals</div>
                    <div class="mt-2 text-2xl font-bold">{{ $latestCount }}</div>
                </div>
            </div>
        </div>
        <div class="grid gap-3 rounded-[1.75rem] border border-white/10 bg-white/10 p-4 backdrop-blur md:grid-cols-3 lg:grid-cols-1">
            <div class="rounded-[1.25rem] bg-white/10 p-4">
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-white/60">Curated</p>
                <p class="mt-2 text-lg font-semibold">Storefront-ready products</p>
            </div>
            <div class="rounded-[1.25rem] bg-white/10 p-4">
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-white/60">Shipping</p>
                <p class="mt-2 text-lg font-semibold">Fast delivery and easy returns</p>
            </div>
            <div class="rounded-[1.25rem] bg-white/10 p-4">
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-white/60">Experience</p>
                <p class="mt-2 text-lg font-semibold">Clean shopping flow on every screen</p>
            </div>
        </div>
    </div>
</section>

<section class="mb-14 grid gap-4 py-2 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-[1.5rem] border border-slate-200/80 bg-white p-6 text-center shadow-sm">
            <div class="value-icon mb-3"><i class="bi bi-truck"></i></div>
            <h3 class="text-sm font-bold text-slate-900">{{ __('shop.home.free_shipping') }}</h3>
            <p class="mt-2 text-sm text-slate-500">{{ __('shop.home.free_shipping_sub') }}</p>
        </div>
        <div class="rounded-[1.5rem] border border-slate-200 bg-white p-6 text-center shadow-sm">
            <div class="value-icon mb-3"><i class="bi bi-shield-lock"></i></div>
            <h3 class="text-sm font-bold text-slate-900">{{ __('shop.home.secure') }}</h3>
            <p class="mt-2 text-sm text-slate-500">{{ __('shop.home.secure_sub') }}</p>
        </div>
        <div class="rounded-[1.5rem] border border-slate-200 bg-white p-6 text-center shadow-sm">
            <div class="value-icon mb-3"><i class="bi bi-arrow-return-left"></i></div>
            <h3 class="text-sm font-bold text-slate-900">{{ __('shop.home.returns') }}</h3>
            <p class="mt-2 text-sm text-slate-500">{{ __('shop.home.returns_sub') }}</p>
        </div>
        <div class="rounded-[1.5rem] border border-slate-200 bg-white p-6 text-center shadow-sm">
            <div class="value-icon mb-3"><i class="bi bi-headset"></i></div>
            <h3 class="text-sm font-bold text-slate-900">{{ __('shop.home.support') }}</h3>
            <p class="mt-2 text-sm text-slate-500">{{ __('shop.home.support_sub') }}</p>
        </div>
</section>

<section id="categories" class="mb-14">
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <div class="section-eyebrow">Collections</div>
            <h2 class="home-section-title font-bold text-slate-900">{{ __('shop.home.shop_by_category') }}</h2>
            <p class="mt-2 max-w-2xl text-slate-500">{{ __('shop.home.shop_by_category_sub') }}</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Browse all products</a>
    </div>
    @if ($categories->isEmpty())
        <div class="alert alert-light">{{ __('shop.home.no_categories') }}</div>
    @else
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($categories->take(4) as $category)
                <div>
                    <a href="{{ route('categories.show', $category->slug) }}" class="home-collection-card block rounded-[1.5rem] border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <img src="{{ $category->imageUrl() }}" alt="{{ $category->localName() }}" class="category-circle mb-4" referrerpolicy="no-referrer-when-downgrade">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <div class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-400">Collection</div>
                                <div class="mt-1 font-semibold text-slate-900">{{ $category->localName() }}</div>
                            </div>
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-slate-100 text-slate-700">
                                <i class="bi bi-arrow-right"></i>
                            </span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
        @if ($categories->count() > 4)
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                @foreach ($categories->slice(4, 2) as $category)
                    <a href="{{ route('categories.show', $category->slug) }}" class="home-editorial-card flex items-end rounded-[1.75rem] border border-slate-200 bg-slate-900 px-6 py-6 text-white shadow-sm" style="background-image: url('{{ $category->imageUrl() }}'); background-size: cover; background-position: center;" referrerpolicy="no-referrer-when-downgrade">
                        <div>
                            <div class="text-[11px] font-semibold uppercase tracking-[0.24em] text-white/60">Featured collection</div>
                            <div class="mt-2 text-2xl font-bold">{{ $category->localName() }}</div>
                            <div class="mt-2 max-w-md text-sm text-white/75">Discover standout pieces curated around this collection.</div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    @endif
</section>

<section id="featured" class="mb-14">
    <div class="mb-8 flex flex-wrap items-end justify-between gap-3">
        <div>
            <div class="section-eyebrow">Featured picks</div>
            <h2 class="home-section-title font-bold text-slate-900">{{ __('shop.home.featured') }}</h2>
            <p class="mt-2 text-slate-500">{{ __('shop.home.featured_sub') }}</p>
        </div>
        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 font-semibold text-shop-primary-dark hover:text-shop-primary">{{ __('shop.home.view_all_products') }} <i class="bi bi-arrow-right"></i></a>
    </div>
    @if ($featuredProducts->isEmpty())
        <div class="alert alert-light">{{ __('shop.home.no_featured') }} <a href="{{ route('products.index') }}">{{ __('shop.home.browse_shop') }}</a>.</div>
    @else
        <div class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-4">
            @foreach ($featuredProducts as $product)
                <div>
                    @php $isRecentlyAdded = $product->created_at && $product->created_at->greaterThanOrEqualTo(now()->subDays(30)); @endphp
                    <div class="product-card-home relative overflow-hidden rounded-[1.5rem] border border-slate-200/80 bg-white shadow-sm hover:border-slate-300">
                        <div class="relative">
                            @if ($product->old_price)
                                <span class="absolute end-3 top-3 rounded-full bg-red-500 px-2.5 py-1 text-xs font-semibold text-white">{{ __('shop.home.sale') }}</span>
                            @elseif ($isRecentlyAdded)
                                <span class="absolute end-3 top-3 rounded-full bg-emerald-500 px-2.5 py-1 text-xs font-semibold text-white">{{ __('shop.home.new_badge') }}</span>
                            @elseif ($product->featured)
                                <span class="absolute end-3 top-3 rounded-full bg-shop-primary px-2.5 py-1 text-xs font-semibold text-white">{{ __('shop.home.featured_badge') }}</span>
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
                            <a href="{{ route('products.show', $product->slug) }}" class="block bg-slate-100">
                                <x-product-thumb :product="$product" class="home-product-image w-full object-cover" />
                            </a>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">{{ $product->category->localName() }}</div>
                                <div class="inline-flex items-center gap-1 text-xs text-amber-500">
                                    <i class="bi bi-star-fill"></i>
                                    <span>4.8</span>
                                </div>
                            </div>
                            <a href="{{ route('products.show', $product->slug) }}" class="mt-2 block font-semibold text-slate-900">{{ $product->localName() }}</a>
                            <p class="mt-2 text-sm leading-6 text-slate-500">{{ \Illuminate\Support\Str::limit(strip_tags($product->localDescription()), 72) }}</p>
                            <div class="mt-3">
                                @if ($product->old_price)
                                    <span class="me-2 text-sm text-slate-400 line-through">${{ number_format($product->old_price, 2) }}</span>
                                @endif
                                <span class="font-bold text-shop-primary-dark">${{ number_format($product->price, 2) }}</span>
                            </div>
                            <div class="mt-3 flex items-center justify-between gap-3">
                                <x-product-color-swatch :product="$product" class="mt-0" />
                                <a href="{{ route('products.show', $product->slug) }}" class="text-sm font-semibold text-shop-primary-dark">View</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>

@if ($latestProducts->isNotEmpty())
<section class="mb-14">
    <div class="mb-8 flex flex-wrap items-end justify-between gap-3">
        <div>
            <div class="section-eyebrow">New arrivals</div>
            <h2 class="home-section-title font-bold text-slate-900">{{ __('shop.home.recently_added') }}</h2>
            <p class="mt-2 text-slate-500">{{ __('shop.home.recently_added_sub') }}</p>
        </div>
        <a href="{{ route('products.recent') }}" class="inline-flex items-center gap-2 font-semibold text-shop-primary-dark hover:text-shop-primary">{{ __('shop.home.view_recently_added') }} <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
        @foreach ($latestProducts as $product)
            <div>
                @php $isRecentlyAdded = $product->created_at && $product->created_at->greaterThanOrEqualTo(now()->subDays(30)); @endphp
                <div class="product-card-home relative overflow-hidden rounded-[1.5rem] border border-slate-200/80 bg-white shadow-sm hover:border-slate-300">
                    @if ($isRecentlyAdded)
                        <span class="absolute end-3 top-3 z-10 rounded-full bg-emerald-500 px-2.5 py-1 text-xs font-semibold text-white">{{ __('shop.home.new_badge') }}</span>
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
                    <a href="{{ route('products.show', $product->slug) }}" class="block bg-slate-100">
                        <x-product-thumb :product="$product" class="h-[200px] w-full object-cover" />
                    </a>
                    <div class="p-4">
                        <div class="flex items-center justify-between gap-3">
                            <div class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">{{ $product->category->localName() }}</div>
                            <div class="inline-flex items-center gap-1 text-xs text-amber-500">
                                <i class="bi bi-star-fill"></i>
                                <span>4.7</span>
                            </div>
                        </div>
                        <a href="{{ route('products.show', $product->slug) }}" class="mt-2 block text-sm font-semibold text-slate-900">{{ $product->localName() }}</a>
                        <p class="mt-2 text-sm leading-6 text-slate-500">{{ \Illuminate\Support\Str::limit(strip_tags($product->localDescription()), 58) }}</p>
                        <div class="mt-2 flex items-center justify-between gap-3">
                            <span class="font-bold text-shop-primary-dark">${{ number_format($product->price, 2) }}</span>
                            <a href="{{ route('products.show', $product->slug) }}" class="text-sm font-semibold text-shop-primary-dark">View</a>
                        </div>
                        <x-product-color-swatch :product="$product" class="mt-2" />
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
            <div class="section-eyebrow !text-white/50">Members club</div>
            <h2 class="text-xl font-bold">{{ __('shop.home.club_title') }}</h2>
            <p class="mt-2 text-white/80">{{ __('shop.home.club_text') }}</p>
        </div>
        <div>
            <form class="flex flex-col gap-3 sm:flex-row" method="POST" action="{{ route('newsletter.subscribe') }}">
                @csrf
                <input type="hidden" name="source" value="home">
                <input type="email" name="email" value="{{ old('source') === 'home' ? old('email') : '' }}" class="w-full rounded-full border border-white/20 bg-white/10 px-4 py-3 text-white placeholder:text-white/60 focus:border-white/30 focus:outline-none" placeholder="{{ __('shop.home.email_placeholder') }}" required>
                <button type="submit" class="btn btn-light whitespace-nowrap">{{ __('shop.home.join_now') }}</button>
            </form>
            @if (session('newsletter_source') === 'home' && session('newsletter_success'))
                <p class="mt-3 text-sm text-emerald-200">{{ session('newsletter_success') }}</p>
            @endif
            @if (old('source') === 'home')
                @error('email')
                    <p class="mt-3 text-sm text-red-200">{{ $message }}</p>
                @enderror
            @endif
        </div>
    </div>
</section>
@endsection
