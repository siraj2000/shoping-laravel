@extends('layouts.shop')

@section('title', 'My Profile')

@section('content')
<nav aria-label="{{ __('shop.a11y.breadcrumb') }}" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="hover:text-shop">{{ __('shop.nav.home') }}</a></li>
        <li class="breadcrumb-item text-slate-900">My profile</li>
    </ol>
</nav>

<section class="mb-8 rounded-[2rem] border border-slate-200/80 bg-white px-6 py-8 shadow-sm sm:px-8">
    <div class="mb-2 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Account</div>
    <h1 class="text-3xl font-bold text-slate-900">My profile</h1>
    <p class="mt-2 text-slate-500">Manage your account details, photo, and password from one place.</p>
</section>

<section class="mb-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-[1.5rem] border border-slate-200/80 bg-white p-5 shadow-sm">
        <div class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Member since</div>
        <div class="mt-3 text-lg font-bold text-slate-900">{{ optional($stats['member_since'])->format('M d, Y') }}</div>
        <p class="mt-1 text-sm text-slate-500">Your account was created on this date.</p>
    </div>
    <div class="rounded-[1.5rem] border border-slate-200/80 bg-white p-5 shadow-sm">
        <div class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Last login</div>
        <div class="mt-3 text-lg font-bold text-slate-900">
            {{ $stats['last_login_at'] ? $stats['last_login_at']->diffForHumans() : 'First session' }}
        </div>
        <p class="mt-1 text-sm text-slate-500">Recent sign-in activity for your account.</p>
    </div>
    <div class="rounded-[1.5rem] border border-slate-200/80 bg-white p-5 shadow-sm">
        <div class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Favorites</div>
        <div class="mt-3 text-lg font-bold text-slate-900">{{ number_format($stats['favorites_count']) }}</div>
        <p class="mt-1 text-sm text-slate-500">Products you have saved for later.</p>
    </div>
    <div class="rounded-[1.5rem] border border-slate-200/80 bg-white p-5 shadow-sm">
        <div class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Orders placed</div>
        <div class="mt-3 text-lg font-bold text-slate-900">{{ number_format($stats['orders_count']) }}</div>
        <p class="mt-1 text-sm text-slate-500">Total completed and pending purchases.</p>
    </div>
</section>

<div class="grid gap-6 lg:grid-cols-2">
    <section class="card">
        <div class="card-header">
            <h2 class="text-lg font-bold text-slate-900">Account information</h2>
            <p class="mt-1 text-sm text-slate-500">Update your public details and upload a profile photo.</p>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PATCH')

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                    <img
                        id="avatarPreview"
                        src="{{ $user->avatarUrl() }}"
                        alt="{{ $user->name }}"
                        class="h-24 w-24 rounded-full border border-slate-200 object-cover shadow-sm"
                    >
                    <div class="flex-1">
                        <label for="avatar" class="form-label">Profile photo</label>
                        <input id="avatar" type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp" class="form-control @error('avatar') is-invalid @enderror">
                        <p class="mt-2 text-sm text-slate-500">Upload a JPG, PNG, or WebP image up to 2 MB.</p>
                        @error('avatar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div>
                    <label for="name" class="form-label">Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label for="email" class="form-label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-slate-50 px-4 py-4">
                    <div>
                        <div class="text-sm font-semibold text-slate-900">Email verification</div>
                        <div class="mt-1 text-sm text-slate-500">
                            {{ $user->hasVerifiedEmail() ? 'Your email address is verified.' : 'Your email address is not verified yet.' }}
                        </div>
                    </div>
                    <span class="badge {{ $user->hasVerifiedEmail() ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }}">
                        {{ $user->hasVerifiedEmail() ? 'Verified' : 'Pending' }}
                    </span>
                </div>

                <button type="submit" class="btn btn-shop">Save changes</button>
            </form>
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <h2 class="text-lg font-bold text-slate-900">Change password</h2>
            <p class="mt-1 text-sm text-slate-500">Use a strong password to keep your account secure.</p>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('profile.password') }}" class="space-y-6">
                @csrf
                @method('PATCH')

                <div>
                    <label for="current_password" class="form-label">Current password</label>
                    <input id="current_password" type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                    @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label for="password" class="form-label">New password</label>
                    <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label for="password_confirmation" class="form-label">Confirm new password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
                </div>

                <div class="rounded-2xl bg-slate-50 px-4 py-4">
                    <div class="text-sm font-semibold text-slate-900">Password tips</div>
                    <ul class="mt-2 space-y-2 text-sm text-slate-500">
                        <li>Use at least 8 characters.</li>
                        <li>Mix letters, numbers, and symbols if possible.</li>
                        <li>Avoid reusing your old password.</li>
                    </ul>
                </div>

                <button type="submit" class="btn btn-shop">Update password</button>
            </form>
        </div>
    </section>
</div>

<section class="card mt-6">
    <div class="card-header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Recent orders</h2>
                <p class="mt-1 text-sm text-slate-500">A quick overview of your latest purchases.</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">Continue shopping</a>
        </div>
    </div>
    <div class="card-body">
        @if ($orders->isEmpty())
            <div class="rounded-2xl bg-slate-50 px-6 py-10 text-center">
                <i class="bi bi-bag text-4xl text-slate-300"></i>
                <p class="mt-4 text-slate-500">You have not placed any orders yet.</p>
                <a href="{{ route('products.index') }}" class="btn btn-shop mt-4">Start shopping</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td class="font-semibold text-slate-900">#{{ $order->id }}</td>
                                <td>{{ optional($order->created_at)->format('M d, Y') }}</td>
                                <td>{{ $order->order_items_count }}</td>
                                <td>
                                    <span class="badge {{ $order->status === 'completed' ? 'bg-success-subtle text-success' : ($order->status === 'pending' ? 'bg-warning-subtle text-warning-emphasis' : 'bg-light text-dark border') }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('profile.orders.show', $order) }}" class="btn btn-outline-secondary btn-sm">View details</a>
                                </td>
                                <td class="text-end font-semibold text-slate-900">${{ number_format((float) $order->total_price, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
    const avatarInput = document.getElementById('avatar');
    const avatarPreview = document.getElementById('avatarPreview');

    if (avatarInput && avatarPreview) {
        avatarInput.addEventListener('change', (event) => {
            const [file] = event.target.files || [];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (loadEvent) => {
                avatarPreview.src = loadEvent.target?.result || avatarPreview.src;
            };
            reader.readAsDataURL(file);
        });
    }
</script>
@endpush
