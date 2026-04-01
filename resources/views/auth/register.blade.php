@extends('layouts.shop')

@section('title', __('shop.auth.register_title', ['brand' => __('shop.brand')]))

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm">
        <div class="px-6 py-10 sm:px-10">
            <div class="mb-8 text-center">
                <span class="mx-auto inline-flex h-16 w-16 items-center justify-center rounded-full bg-shop-primary/10 text-3xl text-shop-primary-dark">
                    <i class="bi bi-person-plus-fill"></i>
                </span>
                <h1 class="mt-4 text-3xl font-bold text-slate-900">{{ __('shop.auth.create_account') }}</h1>
                <p class="mt-2 text-sm text-slate-500">{{ __('shop.auth.register_sub') }}</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('shop.auth.full_name') }}</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="{{ __('shop.auth.full_name_ph') }}" required autofocus>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('shop.auth.email') }}</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="{{ __('shop.auth.email_ph') }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('shop.auth.password') }}</label>
                        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="{{ __('shop.auth.password_min_ph') }}" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('shop.auth.confirm_password') }}</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="{{ __('shop.auth.confirm_password_ph') }}" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-shop btn-lg w-full">
                    <i class="bi bi-person-check"></i>
                    <span>{{ __('shop.auth.submit_register') }}</span>
                </button>
            </form>

            <p class="mt-8 text-center text-sm text-slate-500">
                {{ __('shop.auth.have_account') }}
                <a href="{{ route('login') }}" class="font-semibold text-shop-primary-dark hover:text-shop-primary">{{ __('shop.auth.login_link') }}</a>
            </p>
        </div>
    </div>
</div>
@endsection
