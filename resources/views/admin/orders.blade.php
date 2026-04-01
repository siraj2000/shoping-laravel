@extends('layouts.shop')

@section('title', __('shop.admin.orders_title', ['brand' => __('shop.brand')]))

@push('styles')
<style>
    .admin-order-card {
        border: 1px solid #e5e7eb;
        border-radius: 1.5rem;
        background: #fff;
    }
    .admin-order-meta {
        font-size: 0.86rem;
        color: #64748b;
    }
    .admin-order-block {
        border: 1px solid #e5e7eb;
        border-radius: 1.1rem;
        padding: 1rem;
        background: #f8fafc;
        height: 100%;
    }
    .admin-order-item + .admin-order-item {
        border-top: 1px dashed #dbe4f0;
        margin-top: 0.85rem;
        padding-top: 0.85rem;
    }
</style>
@endpush

@section('content')
<section class="mb-6 rounded-[2rem] border border-slate-200/80 bg-white px-6 py-8 shadow-sm sm:px-8">
<div class="flex flex-wrap items-end justify-between gap-3">
    <div>
        <div class="mb-2 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Admin workspace</div>
        <h1 class="text-3xl font-bold text-slate-900">{{ __('shop.admin.orders_tab') }}</h1>
        <p class="mt-2 text-slate-500">{{ __('shop.admin.orders_sub') }}</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">{{ __('shop.admin.back_products') }}</a>
</div>
</section>

<ul class="nav nav-pills mb-6 gap-2">
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">{{ __('shop.admin.products_tab') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.attributes') }}">{{ __('shop.admin.attributes_tab') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.categories') }}">{{ __('shop.admin.categories_tab') }}</a></li>
    <li class="nav-item"><a class="nav-link active" href="{{ route('admin.orders') }}">{{ __('shop.admin.orders_tab') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.users') }}">{{ __('shop.admin.users_tab') }}</a></li>
</ul>

<div class="mb-6 rounded-[2rem] border border-slate-200/80 bg-white p-6 shadow-sm">
        <form method="get" action="{{ route('admin.orders') }}" class="grid gap-3 md:grid-cols-12 md:items-end">
            <div class="md:col-span-5">
                <label class="form-label small">{{ __('shop.admin.search') }}</label>
                <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('shop.admin.orders_search_ph') }}">
            </div>
            <div class="md:col-span-3">
                <label class="form-label small">{{ __('shop.admin.status') }}</label>
                <select name="status" class="form-select">
                    <option value="">{{ __('shop.admin.all_status') }}</option>
                    @foreach (['pending', 'processing', 'completed', 'cancelled'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ __('shop.order_status.'.$status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="form-label small">{{ __('shop.admin.date_from') }}</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
            </div>
            <div class="md:col-span-2">
                <label class="form-label small">{{ __('shop.admin.date_to') }}</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
            </div>
            <div class="md:col-span-2">
                <button type="submit" class="btn btn-shop w-100">{{ __('shop.admin.filter_btn') }}</button>
            </div>
            <div class="md:col-span-2">
                <a href="{{ route('admin.orders') }}" class="btn btn-outline-secondary w-100">{{ __('shop.admin.clear_btn') }}</a>
            </div>
            <div class="md:col-span-2">
                <a href="{{ route('admin.orders.export', request()->query()) }}" class="btn btn-outline-shop w-100">{{ __('shop.admin.export_csv') }}</a>
            </div>
        </form>
</div>

<div class="mb-6 grid gap-4 md:grid-cols-3">
    <div>
        <div class="admin-order-card h-100 p-5 shadow-sm">
            <div class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">{{ __('shop.admin.total_orders') }}</div>
            <div class="mt-2 text-3xl font-bold text-slate-900">{{ $orders->total() }}</div>
        </div>
    </div>
    <div>
        <div class="admin-order-card h-100 p-5 shadow-sm">
            <div class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">{{ __('shop.admin.total_items_sold') }}</div>
            <div class="mt-2 text-3xl font-bold text-slate-900">{{ $orders->getCollection()->sum(fn ($order) => $order->orderItems->sum('quantity')) }}</div>
        </div>
    </div>
    <div>
        <div class="admin-order-card h-100 p-5 shadow-sm">
            <div class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">{{ __('shop.admin.orders_page_total') }}</div>
            <div class="mt-2 text-3xl font-bold text-slate-900">${{ number_format((float) $orders->getCollection()->sum('total_price'), 2) }}</div>
        </div>
    </div>
</div>

@forelse ($orders as $order)
    <div class="admin-order-card mb-4 p-4 shadow-sm lg:p-5">
        <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
            <div>
                <div class="mb-1 flex flex-wrap items-center gap-2">
                    <h2 class="mb-0 text-lg font-bold text-slate-900">#{{ $order->id }}</h2>
                    <span class="badge bg-light text-dark border">{{ __('shop.order_status.'.$order->status) }}</span>
                    <span class="badge bg-light text-secondary border">{{ __('shop.payment_status.'.$order->payment_status) }}</span>
                </div>
                <div class="font-semibold text-slate-900">{{ $order->full_name }}</div>
                <div class="admin-order-meta">{{ $order->email }} @if($order->phone) · {{ $order->phone }} @endif</div>
                <div class="admin-order-meta">{{ $order->created_at?->format('Y-m-d H:i') }}</div>
            </div>
            <div class="text-lg-end">
                <div class="text-sm text-slate-500">{{ __('shop.admin.total') }}</div>
                <div class="mb-2 text-2xl font-bold text-slate-900">${{ number_format((float) $order->total_price, 2) }}</div>
                <div class="flex flex-wrap gap-2 lg:justify-end">
                    <a href="{{ route('admin.orders.invoice-pdf', $order) }}" class="btn btn-sm btn-shop">{{ __('shop.admin.download_pdf') }}</a>
                    <a href="{{ route('admin.orders.invoice', $order) }}" target="_blank" class="btn btn-sm btn-outline-shop">{{ __('shop.admin.print_invoice') }}</a>
                    <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#order-details-{{ $order->id }}">
                        {{ __('shop.admin.view_order_details') }}
                    </button>
                </div>
            </div>
        </div>

        <div class="mb-4 grid gap-3 lg:grid-cols-3">
            <div>
                <div class="admin-order-block">
                    <div class="mb-2 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">{{ __('shop.admin.customer_details') }}</div>
                    <div class="mb-1"><strong>{{ __('shop.admin.customer') }}:</strong> {{ $order->full_name }}</div>
                    <div class="mb-1"><strong>{{ __('shop.auth.email') }}:</strong> {{ $order->email }}</div>
                    <div class="mb-1"><strong>{{ __('shop.checkout.phone') }}:</strong> {{ $order->phone ?: '-' }}</div>
                    <div><strong>{{ __('shop.admin.user') }}:</strong> {{ $order->user?->name ?? '-' }}</div>
                </div>
            </div>
            <div>
                <div class="admin-order-block">
                    <div class="mb-2 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">{{ __('shop.admin.shipping_details_title') }}</div>
                    <div class="mb-1">{{ $order->address }}</div>
                    <div class="mb-1">{{ $order->city }}{{ $order->state ? ', '.$order->state : '' }}</div>
                    <div class="mb-1">{{ $order->postal_code ?: '-' }}</div>
                    @if ($order->notes)
                        <div class="mt-2 small text-secondary"><strong>{{ __('shop.checkout.order_notes') }}:</strong> {{ $order->notes }}</div>
                    @endif
                </div>
            </div>
            <div>
                <div class="admin-order-block">
                    <div class="mb-2 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">{{ __('shop.admin.order_summary') }}</div>
                    <div class="mb-1 flex justify-between"><span>{{ __('shop.cart.subtotal') }}</span><strong>${{ number_format((float) $order->subtotal, 2) }}</strong></div>
                    <div class="mb-1 flex justify-between"><span>{{ __('shop.checkout.discount_line') }}</span><strong>- ${{ number_format((float) $order->discount_amount, 2) }}</strong></div>
                    <div class="mb-1 flex justify-between"><span>{{ __('shop.cart.shipping') }}</span><strong>${{ number_format((float) $order->shipping_amount, 2) }}</strong></div>
                    <div class="mb-1 flex justify-between"><span>{{ __('shop.cart.tax') }}</span><strong>${{ number_format((float) $order->tax_amount, 2) }}</strong></div>
                    <div class="mb-1 flex justify-between"><span>{{ __('shop.admin.payment_method') }}</span><strong>{{ __('shop.payment_method.'.$order->payment_method) }}</strong></div>
                    <div class="mb-1 flex justify-between"><span>{{ __('shop.admin.payment_status') }}</span><strong>{{ __('shop.payment_status.'.$order->payment_status) }}</strong></div>
                    <div class="mt-2 flex justify-between border-t border-slate-200 pt-2"><span>{{ __('shop.admin.total') }}</span><strong>${{ number_format((float) $order->total_price, 2) }}</strong></div>
                </div>
            </div>
        </div>

        <div class="collapse show" id="order-details-{{ $order->id }}">
            <div class="admin-order-block mb-3">
                <div class="mb-3 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">{{ __('shop.admin.purchased_items') }}</div>
                @foreach ($order->orderItems as $item)
                    <div class="admin-order-item">
                        <div class="flex flex-wrap justify-between gap-3">
                            <div>
                                <div class="font-semibold text-slate-900">{{ $item->product?->localName() ?? __('shop.checkout_success.removed_product') }}</div>
                                @if ($item->variant)
                                    <div class="small text-secondary">{{ $item->variant->optionSummary() ?: $item->variant->sku }}</div>
                                @endif
                                <div class="small text-secondary">{{ __('shop.checkout.qty_line', ['qty' => $item->quantity, 'price' => '$'.number_format((float) $item->price, 2)]) }}</div>
                            </div>
                            <div class="text-end">
                                <div class="small text-secondary">{{ __('shop.admin.line_total') }}</div>
                                <div class="font-semibold text-slate-900">${{ number_format((float) $item->price * $item->quantity, 2) }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <form method="post" action="{{ route('admin.orders.status', $order) }}" class="flex flex-wrap items-end gap-2">
                @csrf
                @method('PATCH')
                <div>
                    <label class="form-label small">{{ __('shop.admin.status') }}</label>
                    <select name="status" class="form-select form-select-sm w-[180px]">
                        @foreach (['pending', 'processing', 'completed', 'cancelled'] as $status)
                            <option value="{{ $status }}" @selected($order->status === $status)>{{ __('shop.order_status.'.$status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button type="submit" class="btn btn-outline-secondary btn-sm">{{ __('shop.admin.update_status_btn') }}</button>
                </div>
            </form>
        </div>
    </div>
@empty
    <div class="rounded-[2rem] border border-slate-200/80 bg-white px-6 py-8 text-center text-slate-500 shadow-sm">{{ __('shop.admin.no_orders') }}
    </div>
@endforelse

<div class="rounded-[2rem] border border-slate-200/80 bg-white p-6 shadow-sm">
        {{ $orders->links() }}
</div>
@endsection
