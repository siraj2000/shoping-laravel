@extends('layouts.shop')

@section('title', __('shop.auth.forgot_password_title', ['brand' => __('shop.brand')]))

@section('content')
<div class="mx-auto max-w-xl">
    <div class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm">
        <div class="px-6 py-10 sm:px-10">
            <div class="mb-8 text-center">
                <span class="mx-auto inline-flex h-16 w-16 items-center justify-center rounded-full bg-shop-primary/10 text-3xl text-shop-primary-dark">
                    <i class="bi bi-envelope-paper"></i>
                </span>
                <h1 class="mt-4 text-3xl font-bold text-slate-900">{{ __('shop.auth.forgot_password_heading') }}</h1>
                <p class="mt-2 text-sm text-slate-500">{{ __('shop.auth.forgot_password_sub') }}</p>
            </div>

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('shop.auth.email') }}</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="{{ __('shop.auth.email_ph') }}" required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-shop btn-lg w-full">{{ __('shop.auth.send_reset_link') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
