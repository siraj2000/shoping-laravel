@extends('layouts.shop')

@section('title', __('shop.auth.verify_email_title', ['brand' => __('shop.brand')]))

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm">
        <div class="px-6 py-12 text-center sm:px-10">
            <span class="mx-auto inline-flex h-16 w-16 items-center justify-center rounded-full bg-shop-primary/10 text-3xl text-shop-primary-dark">
                <i class="bi bi-envelope-check"></i>
            </span>
            <h1 class="mt-4 text-3xl font-bold text-slate-900">{{ __('shop.auth.verify_email_heading') }}</h1>
            <p class="mx-auto mt-3 max-w-xl text-sm text-slate-500">{{ __('shop.auth.verify_email_sub') }}</p>

            <form method="POST" action="{{ route('verification.send') }}" class="mt-8">
                @csrf
                <button type="submit" class="btn btn-shop btn-lg">{{ __('shop.auth.resend_verification') }}</button>
            </form>

            <p class="mt-4 text-sm text-slate-500">{{ __('shop.auth.verify_email_checkout_notice') }}</p>
        </div>
    </div>
</div>
@endsection
