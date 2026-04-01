@extends('layouts.shop')

@section('title', __('shop.auth.login_title', ['brand' => __('shop.brand')]))

@section('content')
<div class="mx-auto max-w-xl">
    <div class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm">
        <div class="px-6 py-10 sm:px-10">
            <div class="mb-8 text-center">
                <span class="mx-auto inline-flex h-16 w-16 items-center justify-center rounded-full bg-shop-primary/10 text-3xl text-shop-primary-dark">
                    <i class="bi bi-person-circle"></i>
                </span>
                <h1 class="mt-4 text-3xl font-bold text-slate-900">{{ __('shop.auth.welcome_back') }}</h1>
                <p class="mt-2 text-sm text-slate-500">{{ __('shop.auth.login_sub') }}</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('shop.auth.email') }}</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="{{ __('shop.auth.email_ph') }}"
                        required
                        autofocus
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('shop.auth.password') }}</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="{{ __('shop.auth.password_ph') }}"
                        required
                    >
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="flex items-center justify-between gap-4 text-sm">
                    <label class="inline-flex items-center gap-2 text-slate-600">
                        <input type="checkbox" id="remember" name="remember" checked class="h-4 w-4 rounded border-slate-300 text-shop-primary focus:ring-shop-primary/20">
                        <span>{{ __('shop.auth.remember') }}</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="font-semibold text-shop-primary-dark hover:text-shop-primary">{{ __('shop.auth.forgot_password') }}</a>
                </div>

                <button type="submit" class="btn btn-shop btn-lg w-full">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>{{ __('shop.auth.submit_login') }}</span>
                </button>
            </form>

            <p class="mt-8 text-center text-sm text-slate-500">
                {{ __('shop.auth.no_account') }}
                <a href="{{ route('register') }}" class="font-semibold text-shop-primary-dark hover:text-shop-primary">{{ __('shop.auth.register_link') }}</a>
            </p>
        </div>
    </div>
</div>
@endsection
