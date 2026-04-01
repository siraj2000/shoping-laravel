@extends('layouts.shop')

@section('title', __('shop.admin.users_title', ['brand' => __('shop.brand')]))

@section('content')
<section class="mb-6 rounded-[2rem] border border-slate-200/80 bg-white px-6 py-8 shadow-sm sm:px-8">
<div class="flex flex-wrap items-end justify-between gap-3">
    <div>
        <div class="mb-2 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Admin workspace</div>
        <h1 class="text-3xl font-bold text-slate-900">{{ __('shop.admin.users_tab') }}</h1>
        <p class="mt-2 text-slate-500">{{ __('shop.admin.users_sub') }}</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">{{ __('shop.admin.back_products') }}</a>
</div>
</section>

<ul class="nav nav-pills mb-6 gap-2">
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">{{ __('shop.admin.products_tab') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.attributes') }}">{{ __('shop.admin.attributes_tab') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.categories') }}">{{ __('shop.admin.categories_tab') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.orders') }}">{{ __('shop.admin.orders_tab') }}</a></li>
    <li class="nav-item"><a class="nav-link active" href="{{ route('admin.users') }}">{{ __('shop.admin.users_tab') }}</a></li>
</ul>

<div class="overflow-hidden rounded-[2rem] border border-slate-200/80 bg-white shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light small text-uppercase text-secondary">
                <tr>
                    <th>{{ __('shop.admin.user') }}</th>
                    <th>{{ __('shop.admin.role') }}</th>
                    <th>{{ __('shop.admin.orders_tab') }}</th>
                    <th>{{ __('shop.admin.cart_items') }}</th>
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
                            <span class="badge {{ $user->role === 'super_admin' ? 'bg-danger-subtle text-danger-emphasis' : ($user->role === 'admin' ? 'bg-warning-subtle text-warning-emphasis' : 'bg-light text-dark border') }}">
                                {{ __('shop.admin.role_'.$user->role) }}
                            </span>
                        </td>
                        <td>{{ $user->orders_count }}</td>
                        <td>{{ $user->carts_count }}</td>
                        <td class="small text-secondary">{{ $user->created_at?->format('Y-m-d H:i') }}</td>
                        <td class="text-end">
                            @if ($user->isSuperAdmin())
                                <span class="badge bg-danger-subtle text-danger-emphasis">{{ __('shop.admin.super_admin_nav') }}</span>
                            @else
                                <form method="post" action="{{ route('admin.users.role', $user) }}" class="inline-flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" class="form-select form-select-sm w-[120px]">
                                        <option value="user" @selected($user->role === 'user')>{{ __('shop.admin.role_user') }}</option>
                                        <option value="admin" @selected($user->role === 'admin')>{{ __('shop.admin.role_admin') }}</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">{{ __('shop.admin.update_role_btn') }}</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-500">{{ __('shop.admin.no_users') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-body">
        {{ $users->links() }}
    </div>
</div>
@endsection
