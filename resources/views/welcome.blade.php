@extends('layouts.shop')

@section('title', __('shop.laravel_welcome.title', ['brand' => __('shop.brand')]))

@section('content')
<div class="mx-auto max-w-4xl py-16 text-center">
    <h1 class="text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl">{{ __('shop.laravel_welcome.heading') }}</h1>
    <p class="mx-auto mt-4 max-w-2xl text-lg leading-8 text-slate-500">{{ __('shop.laravel_welcome.lead') }}</p>
    <p class="mx-auto mt-3 max-w-2xl text-sm leading-6 text-slate-400">{{ __('shop.laravel_welcome.starter_note') }}</p>
    <div class="mt-8 flex flex-wrap justify-center gap-3">
        <a href="{{ route('home') }}" class="btn btn-shop btn-lg px-6">{{ __('shop.laravel_welcome.to_store') }}</a>
        <a href="{{ __('shop.laravel_welcome.docs_url') }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary btn-lg px-6">{{ __('shop.laravel_welcome.read_docs') }}</a>
    </div>
</div>
@endsection
