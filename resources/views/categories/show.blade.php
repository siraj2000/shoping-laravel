@extends('layouts.shop')

@section('title', __('shop.category.title', ['name' => $category->localName(), 'brand' => __('shop.brand')]))

@section('content')
<nav aria-label="{{ __('shop.a11y.breadcrumb') }}" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="hover:text-shop">{{ __('shop.category.breadcrumb_home') }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="hover:text-shop">{{ __('shop.category.breadcrumb_shop') }}</a></li>
        <li class="breadcrumb-item text-slate-900">{{ $category->localName() }}</li>
    </ol>
</nav>

<div class="mb-8 overflow-hidden rounded-[2rem] border border-slate-200/80 bg-white shadow-sm">
    <div class="grid gap-0 md:grid-cols-[minmax(0,320px)_1fr]">
        <div class="bg-slate-100">
            <img
                src="{{ $category->imageUrl() }}"
                alt="{{ $category->localName() }}"
                class="h-full min-h-[260px] w-full object-cover"
                referrerpolicy="no-referrer-when-downgrade"
            >
        </div>
        <div class="flex items-center px-6 py-8 sm:px-8">
            <div>
                <div class="mb-2 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Category spotlight</div>
                <h1 class="text-3xl font-bold text-slate-900">{{ $category->localName() }}</h1>
                @if ($category->description || $category->description_ar)
                    <p class="mt-3 max-w-2xl leading-7 text-slate-500">{{ $category->localDescription() }}</p>
                @endif
            </div>
        </div>
    </div>
</div>

@if ($products->isEmpty())
    <div class="alert alert-light">
        {{ __('shop.category.empty') }}
        <a href="{{ route('products.index') }}" class="fw-semibold text-shop">{{ __('shop.category.browse_all') }}</a>
    </div>
@else
    <div class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-4">
        @foreach ($products as $product)
            <div class="overflow-hidden rounded-[1.5rem] border border-slate-200/80 bg-white shadow-sm transition hover:-translate-y-1 hover:border-slate-300 hover:shadow-md">
                <div class="relative">
                    @if ($product->old_price)
                        <span class="absolute end-3 top-3 inline-flex rounded-full bg-red-500 px-2.5 py-1 text-xs font-semibold text-white">{{ __('shop.category.sale') }}</span>
                    @endif
                    @auth
                        @php $isFavorite = in_array($product->id, $favoriteIds ?? [], true); @endphp
                        <div class="absolute start-3 top-3 z-10">
                            <form method="POST" action="{{ $isFavorite ? route('favorites.destroy', $product) : route('favorites.store', $product) }}">
                                @csrf
                                @if ($isFavorite)
                                    @method('DELETE')
                                @endif
                                <button type="submit" class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/90 text-slate-700 shadow-sm backdrop-blur hover:text-red-500" title="{{ $isFavorite ? __('shop.favorites.remove') : __('shop.favorites.add') }}">
                                    <i class="bi {{ $isFavorite ? 'bi-heart-fill text-danger' : 'bi-heart' }}"></i>
                                </button>
                            </form>
                        </div>
                    @endauth
                    <a href="{{ route('products.show', $product->slug) }}" class="block bg-slate-100">
                        <x-product-thumb :product="$product" class="h-56 w-full object-cover" />
                    </a>
                </div>
                <div class="p-4">
                    <div class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">{{ $product->category->localName() }}</div>
                    <a href="{{ route('products.show', $product->slug) }}" class="mt-2 block font-semibold text-slate-900 hover:text-shop-primary-dark">{{ $product->localName() }}</a>
                    <div class="mt-3">
                            @if ($product->old_price)
                                <span class="me-2 text-sm text-slate-400 line-through">${{ number_format($product->old_price, 2) }}</span>
                            @endif
                            <span class="text-base font-bold text-shop-primary-dark">${{ number_format($product->price, 2) }}</span>
                    </div>
                    <x-product-color-swatch :product="$product" />
                    </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8 flex justify-center">
        {{ $products->links() }}
    </div>
@endif
@endsection
