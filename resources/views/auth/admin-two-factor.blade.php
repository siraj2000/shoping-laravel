@extends('layouts.shop')

@section('title', 'Admin Verification')

@section('content')
<div class="mx-auto max-w-xl">
    <div class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm">
        <div class="px-6 py-10 sm:px-10">
            <div class="mb-8 text-center">
                <span class="mx-auto inline-flex h-16 w-16 items-center justify-center rounded-full bg-shop-primary/10 text-3xl text-shop-primary-dark">
                    <i class="bi bi-shield-lock"></i>
                </span>
                <h1 class="mt-4 text-3xl font-bold text-slate-900">Admin verification</h1>
                <p class="mt-2 text-sm text-slate-500">Enter the 6-digit code sent to your email to complete sign-in.</p>
            </div>

            <form method="POST" action="{{ route('admin.2fa.verify') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="code" class="mb-2 block text-sm font-semibold text-slate-700">Verification code</label>
                    <input
                        type="text"
                        id="code"
                        name="code"
                        value="{{ old('code') }}"
                        class="form-control @error('code') is-invalid @enderror text-center text-lg tracking-[0.5em]"
                        inputmode="numeric"
                        maxlength="6"
                        required
                        autofocus
                    >
                    @error('code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-shop btn-lg w-full">Verify and continue</button>
            </form>
        </div>
    </div>
</div>
@endsection
