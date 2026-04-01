@extends('layouts.shop')

@section('title', __('shop.favorites.title', ['brand' => __('shop.brand')]))

@section('content')
<nav aria-label="{{ __('shop.a11y.breadcrumb') }}" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="hover:text-shop">{{ __('shop.favorites.breadcrumb_home') }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="hover:text-shop">{{ __('shop.favorites.breadcrumb_shop') }}</a></li>
        <li class="breadcrumb-item text-slate-900">{{ __('shop.favorites.breadcrumb_favorites') }}</li>
    </ol>
</nav>

<section class="mb-8 rounded-[2rem] border border-slate-200/80 bg-white px-6 py-8 shadow-sm sm:px-8">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <div class="mb-2 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Saved items</div>
            <h1 class="text-3xl font-bold text-slate-900">{{ __('shop.favorites.heading') }}</h1>
            <p class="mt-1 text-slate-500">{{ __('shop.favorites.subheading') }}</p>
        </div>
        @if ($favorites->total() > 0)
            <span class="inline-flex rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm">{{ __('shop.favorites.items', ['count' => $favorites->total()]) }}</span>
        @endif
    </div>
</section>

@if ($favorites->isEmpty())
    <div class="rounded-[2rem] border border-slate-200 bg-white px-6 py-14 text-center shadow-sm">
        <i class="bi bi-heart text-5xl text-slate-300"></i>
        <p class="mt-4 text-slate-500">{{ __('shop.favorites.empty') }}</p>
        <a href="{{ route('products.index') }}" class="btn btn-shop mt-6">{{ __('shop.favorites.browse') }}</a>
    </div>
@else
    <div class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-4">
        @foreach ($favorites as $product)
            <div class="overflow-hidden rounded-[1.5rem] border border-slate-200/80 bg-white shadow-sm transition hover:-translate-y-1 hover:border-slate-300 hover:shadow-md">
                <div class="relative">
                    <a href="{{ route('products.show', $product->slug) }}" class="block bg-slate-100">
                        <x-product-thumb :product="$product" class="h-56 w-full object-cover" />
                    </a>
                    <div class="absolute end-3 top-3">
                        <form method="POST" action="{{ route('favorites.destroy', $product) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-red-500 text-white shadow-sm hover:bg-red-600" title="{{ __('shop.favorites.remove') }}">
                                <i class="bi bi-heart-fill"></i>
                            </button>
                        </form>
                    </div>
                </div>
                <div class="p-4">
                    <div class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">{{ $product->category->localName() }}</div>
                    <a href="{{ route('products.show', $product->slug) }}" class="mt-2 block font-semibold text-slate-900 hover:text-shop-primary-dark">{{ $product->localName() }}</a>
                    <div class="mt-3">
                        <span class="text-base font-bold text-shop-primary-dark">${{ number_format((float) $product->price, 2) }}</span>
                            @if ($product->old_price)
                            <span class="ms-2 text-sm text-slate-400 line-through">${{ number_format((float) $product->old_price, 2) }}</span>
                            @endif
                    </div>
                    <div class="mt-4 flex gap-3">
                        <a href="{{ route('products.show', $product->slug) }}" class="btn btn-outline-secondary flex-1">{{ __('shop.favorites.view_product') }}</a>
                        <form method="POST" action="{{ route('cart.add') }}" class="flex-1">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn btn-shop w-full">{{ __('shop.product_show.add_to_cart') }}</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8 flex justify-center">
        {{ $favorites->links() }}
    </div>
@endif
@endsection
