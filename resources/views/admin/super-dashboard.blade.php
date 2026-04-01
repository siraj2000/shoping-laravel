@extends('layouts.app')

@section('title', __('shop.admin.super_admin_title'))

@section('content')
<div class="space-y-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">{{ __('shop.admin.super_admin_heading') }}</h1>
            <p class="mt-1 text-slate-500">{{ __('shop.admin.super_admin_sub') }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                <i class="bi bi-speedometer2"></i>{{ __('shop.nav.dashboard') }}
            </a>
            <a href="{{ route('home') }}" class="btn btn-outline-dark">
                <i class="bi bi-house-door"></i>{{ __('shop.admin.back') }}
            </a>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card"><div class="card-body"><div class="text-sm text-slate-500">{{ __('shop.admin.users_tab') }}</div><div class="mt-2 text-3xl font-bold">{{ $stats['users'] }}</div></div></div>
        <div class="card"><div class="card-body"><div class="text-sm text-slate-500">{{ __('shop.admin.super_admin_admins_count') }}</div><div class="mt-2 text-3xl font-bold">{{ $stats['admins'] }}</div></div></div>
        <div class="card"><div class="card-body"><div class="text-sm text-slate-500">{{ __('shop.admin.products_tab') }}</div><div class="mt-2 text-3xl font-bold">{{ $stats['products'] }}</div></div></div>
        <div class="card"><div class="card-body"><div class="text-sm text-slate-500">{{ __('shop.admin.variants_title') }}</div><div class="mt-2 text-3xl font-bold">{{ $stats['variants'] }}</div></div></div>
        <div class="card"><div class="card-body"><div class="text-sm text-slate-500">{{ __('shop.admin.categories_tab') }}</div><div class="mt-2 text-3xl font-bold">{{ $stats['categories'] }}</div></div></div>
        <div class="card"><div class="card-body"><div class="text-sm text-slate-500">{{ __('shop.admin.attributes_tab') }}</div><div class="mt-2 text-3xl font-bold">{{ $stats['attributes'] }}</div></div></div>
        <div class="card"><div class="card-body"><div class="text-sm text-slate-500">{{ __('shop.admin.orders_tab') }}</div><div class="mt-2 text-3xl font-bold">{{ $stats['orders'] }}</div></div></div>
        <div class="card"><div class="card-body"><div class="text-sm text-slate-500">{{ __('shop.admin.super_admin_revenue') }}</div><div class="mt-2 text-3xl font-bold">${{ number_format($stats['revenue'], 2) }}</div></div></div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="text-xl font-semibold text-slate-900">{{ __('shop.admin.super_admin_settings_title') }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ __('shop.admin.super_admin_settings_sub') }}</p>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('super-admin.settings.update') }}" class="grid gap-5 md:grid-cols-2">
                @csrf
                @method('PATCH')
                <div>
                    <label class="form-label">{{ __('shop.admin.super_admin_store_name') }}</label>
                    <input type="text" name="store_name" value="{{ old('store_name', $settings['store_name']) }}" class="form-control @error('store_name') is-invalid @enderror" required>
                    @error('store_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">{{ __('shop.checkout.email') }}</label>
                    <input type="email" name="store_email" value="{{ old('store_email', $settings['store_email']) }}" class="form-control @error('store_email') is-invalid @enderror">
                    @error('store_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">{{ __('shop.checkout.phone') }}</label>
                    <input type="text" name="store_phone" value="{{ old('store_phone', $settings['store_phone']) }}" class="form-control @error('store_phone') is-invalid @enderror">
                    @error('store_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">{{ __('shop.admin.super_admin_store_address') }}</label>
                    <input type="text" name="store_address" value="{{ old('store_address', $settings['store_address']) }}" class="form-control @error('store_address') is-invalid @enderror">
                    @error('store_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="form-label">{{ __('shop.admin.super_admin_footer_tagline') }}</label>
                    <textarea name="footer_tagline" rows="3" class="form-control @error('footer_tagline') is-invalid @enderror">{{ old('footer_tagline', $settings['footer_tagline']) }}</textarea>
                    @error('footer_tagline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">{{ __('shop.footer_social.facebook') }}</label>
                    <input type="url" name="facebook_url" value="{{ old('facebook_url', $settings['facebook_url']) }}" class="form-control @error('facebook_url') is-invalid @enderror" placeholder="https://facebook.com/your-page">
                    @error('facebook_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">{{ __('shop.footer_social.instagram') }}</label>
                    <input type="url" name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url']) }}" class="form-control @error('instagram_url') is-invalid @enderror" placeholder="https://instagram.com/your-page">
                    @error('instagram_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">{{ __('shop.footer_social.twitter') }}</label>
                    <input type="url" name="twitter_url" value="{{ old('twitter_url', $settings['twitter_url']) }}" class="form-control @error('twitter_url') is-invalid @enderror" placeholder="https://x.com/your-page">
                    @error('twitter_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="md:col-span-2">
                    <button type="submit" class="btn btn-shop">{{ __('shop.admin.save_changes') }}</button>
                </div>
            </form>
        </div>
    </div>

    <div class="grid gap-8 xl:grid-cols-[1.1fr_1fr]">
        <div class="card">
            <div class="card-header">
                <h2 class="text-xl font-semibold text-slate-900">{{ __('shop.admin.super_admin_create_title') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('shop.admin.super_admin_create_sub') }}</p>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('super-admin.admins.store') }}" class="grid gap-5 md:grid-cols-2">
                    @csrf
                    <div>
                        <label class="form-label">{{ __('shop.admin.user') }}</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="form-label">{{ __('shop.checkout.email') }}</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="form-label">{{ __('shop.admin.role') }}</label>
                        <select name="role" class="form-select @error('role') is-invalid @enderror">
                            <option value="admin" @selected(old('role', 'admin') === 'admin')>{{ __('shop.admin.role_admin') }}</option>
                            <option value="super_admin" @selected(old('role') === 'super_admin')>{{ __('shop.admin.role_super_admin') }}</option>
                        </select>
                        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="form-label">{{ __('shop.auth.password') }}</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="form-label">{{ __('shop.auth.confirm_password') }}</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <div class="md:col-span-2">
                        <button type="submit" class="btn btn-dark">{{ __('shop.admin.super_admin_create_btn') }}</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="text-xl font-semibold text-slate-900">{{ __('shop.admin.super_admin_users_title') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('shop.admin.super_admin_users_sub') }}</p>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ __('shop.admin.user') }}</th>
                            <th>{{ __('shop.admin.role') }}</th>
                            <th>{{ __('shop.admin.date') }}</th>
                            <th class="text-end">{{ __('shop.admin.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>
                                    <div class="font-semibold">{{ $user->name }}</div>
                                    <div class="text-sm text-slate-500">{{ $user->email }}</div>
                                </td>
                                <td>
                                    <span class="badge {{ $user->role === 'super_admin' ? 'bg-danger text-white' : ($user->role === 'admin' ? 'bg-warning-subtle text-warning-emphasis' : 'bg-light text-dark') }}">
                                        {{ __('shop.admin.role_'.$user->role) }}
                                    </span>
                                </td>
                                <td class="text-sm text-slate-500">{{ $user->created_at?->format('Y-m-d H:i') }}</td>
                                <td>
                                    <div class="flex flex-wrap justify-end gap-2">
                                        <form method="POST" action="{{ route('super-admin.users.role', $user) }}" class="flex flex-wrap items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <select name="role" class="form-select form-select-sm min-w-[160px]">
                                                <option value="user" @selected($user->role === 'user')>{{ __('shop.admin.role_user') }}</option>
                                                <option value="admin" @selected($user->role === 'admin')>{{ __('shop.admin.role_admin') }}</option>
                                                <option value="super_admin" @selected($user->role === 'super_admin')>{{ __('shop.admin.role_super_admin') }}</option>
                                            </select>
                                            <button type="submit" class="btn btn-dark btn-sm">{{ __('shop.admin.update_role_btn') }}</button>
                                        </form>
                                        @if (in_array($user->role, ['admin', 'super_admin'], true))
                                            <form method="POST" action="{{ route('super-admin.admins.destroy', $user) }}" onsubmit="return confirm('{{ __('shop.admin.super_admin_delete_confirm') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm">{{ __('shop.admin.delete') }}</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-slate-500">{{ __('shop.admin.no_users') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-body">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
