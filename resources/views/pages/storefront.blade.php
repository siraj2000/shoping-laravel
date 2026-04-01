@extends('layouts.shop')

@section('title', $content['title'].' - '.__('shop.brand'))

@section('content')
<nav aria-label="{{ __('shop.a11y.breadcrumb') }}" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="hover:text-shop">{{ __('shop.products.breadcrumb_home') }}</a></li>
        <li class="breadcrumb-item text-slate-900">{{ $content['title'] }}</li>
    </ol>
</nav>

<section class="mb-6 rounded-[2rem] border border-slate-200/80 bg-white px-6 py-8 shadow-sm sm:px-8">
    <div class="mb-2 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">{{ $content['eyebrow'] }}</div>
    <h1 class="text-3xl font-bold text-slate-900">{{ $content['title'] }}</h1>
    <p class="mt-3 max-w-3xl text-slate-500">{{ $content['intro'] }}</p>
</section>

<div class="grid gap-4 md:grid-cols-3">
    @foreach ($content['sections'] as $section)
        <section class="rounded-[1.5rem] border border-slate-200/80 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900">{{ $section['title'] }}</h2>
            <p class="mt-3 leading-7 text-slate-500">{{ $section['body'] }}</p>
        </section>
    @endforeach
</div>
@endsection
