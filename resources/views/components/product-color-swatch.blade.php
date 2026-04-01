@props(['product'])

@php
    use App\Support\ColorMap;
@endphp

@if ($product->color)
    <a href="{{ route('products.show', $product->slug) }}" {{ $attributes->merge(['class' => 'mt-2 inline-flex items-center gap-2 text-sm text-slate-700 no-underline']) }} title="{{ $product->localColor() }}">
        <span class="inline-block h-5 w-5 shrink-0 rounded-full border border-slate-200 shadow-sm" style="background-color: {{ ColorMap::hex($product->color ?? '') }};"></span>
        <span class="text-sm text-slate-700">{{ $product->localColor() }}</span>
    </a>
@endif
