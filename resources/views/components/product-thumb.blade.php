@props(['product'])

@php
    $src = $product->imageUrl();
@endphp

<img src="{{ $src }}" alt="{{ $product->localName() }}" {{ $attributes }} loading="lazy" referrerpolicy="no-referrer-when-downgrade">
