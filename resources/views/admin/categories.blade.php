@extends('layouts.shop')

@section('title', __('shop.admin.categories_title', ['brand' => __('shop.brand')]))

@section('content')
<section class="mb-6 rounded-[2rem] border border-slate-200/80 bg-white px-6 py-8 shadow-sm sm:px-8">
<div class="flex flex-wrap items-end justify-between gap-3">
    <div>
        <div class="mb-2 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Admin workspace</div>
        <h1 class="text-3xl font-bold text-slate-900">{{ __('shop.admin.categories_tab') }}</h1>
        <p class="mt-2 text-slate-500">{{ __('shop.admin.categories_sub') }}</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">{{ __('shop.admin.back_products') }}</a>
</div>
</section>

<ul class="nav nav-pills mb-6 gap-2">
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">{{ __('shop.admin.products_tab') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.attributes') }}">{{ __('shop.admin.attributes_tab') }}</a></li>
    <li class="nav-item"><a class="nav-link active" href="{{ route('admin.categories') }}">{{ __('shop.admin.categories_tab') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.orders') }}">{{ __('shop.admin.orders_tab') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.users') }}">{{ __('shop.admin.users_tab') }}</a></li>
</ul>

<div class="mb-6 rounded-[2rem] border border-slate-200/80 bg-white shadow-sm">
    <div class="border-b border-slate-200 px-6 py-4">
        <h2 class="text-lg font-bold text-slate-900">{{ __('shop.admin.add_category') }}</h2>
    </div>
    <div class="p-6">
        <form method="post" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" class="grid gap-4 md:grid-cols-12">
            @csrf
            <div class="md:col-span-4">
                <label class="form-label text-slate-700">{{ __('shop.admin.name_en') }}</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="md:col-span-4">
                <label class="form-label text-slate-700">{{ __('shop.admin.name_ar') }}</label>
                <input type="text" name="name_ar" class="form-control">
            </div>
            <div class="md:col-span-4">
                <label class="form-label text-slate-700">{{ __('shop.admin.image_url') }}</label>
                <input type="text" name="image" class="form-control">
            </div>
            <div class="md:col-span-4">
                <label class="form-label text-slate-700">{{ __('shop.admin.image_file') }}</label>
                <input type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp,.gif,.svg" class="form-control">
                <div class="small text-muted mt-1">{{ __('shop.admin.image_upload_hint') }}</div>
            </div>
            <div class="md:col-span-6">
                <label class="form-label text-slate-700">{{ __('shop.admin.description_en') }}</label>
                <textarea name="description" rows="2" class="form-control"></textarea>
            </div>
            <div class="md:col-span-6">
                <label class="form-label text-slate-700">{{ __('shop.admin.description_ar') }}</label>
                <textarea name="description_ar" rows="2" class="form-control"></textarea>
            </div>
            <div class="md:col-span-3 flex items-end">
                <div class="form-check">
                    <input type="checkbox" name="status" value="1" class="form-check-input" id="catStatusNew" checked>
                    <label for="catStatusNew" class="form-check-label text-slate-700">{{ __('shop.admin.active') }}</label>
                </div>
            </div>
            <div class="md:col-span-12">
                <button type="submit" class="btn btn-shop">{{ __('shop.admin.create_category_btn') }}</button>
            </div>
        </form>
    </div>
</div>

<div class="overflow-hidden rounded-[2rem] border border-slate-200/80 bg-white shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light small text-uppercase text-secondary">
                <tr>
                    <th>{{ __('shop.admin.category') }}</th>
                    <th>{{ __('shop.admin.status') }}</th>
                    <th>{{ __('shop.admin.products_count') }}</th>
                    <th class="text-end">{{ __('shop.admin.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <img src="{{ $category->imageUrl() }}" alt="{{ $category->localName() }}" class="h-[42px] w-[42px] rounded-xl border border-slate-200 object-cover">
                                <div>
                                    <div class="font-semibold text-slate-900">{{ $category->localName() }}</div>
                                    <div class="text-sm text-slate-600">{{ $category->slug }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $category->status ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                {{ $category->status ? __('shop.admin.active') : __('shop.admin.inactive') }}
                            </span>
                        </td>
                        <td class="font-medium text-slate-700">{{ $category->products_count }}</td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#edit-cat-{{ $category->id }}">
                                {{ __('shop.admin.edit') }}
                            </button>
                            <form method="post" action="{{ route('admin.categories.destroy', $category) }}" class="inline" onsubmit="return confirm(@json(__('shop.admin.delete_confirm')));">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('shop.admin.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                    <tr class="collapse" id="edit-cat-{{ $category->id }}">
                        <td colspan="4" class="bg-slate-50 text-slate-700">
                            <form method="post" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data" class="grid gap-3 p-2 md:grid-cols-12">
                                @csrf
                                @method('PATCH')
                                <div class="md:col-span-3">
                                    <label class="form-label small text-slate-600">{{ __('shop.admin.name_en') }}</label>
                                    <input type="text" name="name" value="{{ $category->name }}" class="form-control form-control-sm" required>
                                </div>
                                <div class="md:col-span-3">
                                    <label class="form-label small text-slate-600">{{ __('shop.admin.name_ar') }}</label>
                                    <input type="text" name="name_ar" value="{{ $category->name_ar }}" class="form-control form-control-sm">
                                </div>
                                <div class="md:col-span-3">
                                    <label class="form-label small text-slate-600">{{ __('shop.admin.image_url') }}</label>
                                    <input type="text" name="image" value="{{ $category->image }}" class="form-control form-control-sm">
                                </div>
                                <div class="md:col-span-3">
                                    <label class="form-label small text-slate-600">{{ __('shop.admin.image_file') }}</label>
                                    <input type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp,.gif,.svg" class="form-control form-control-sm">
                                    <div class="small text-muted mt-1">{{ __('shop.admin.image_upload_hint') }}</div>
                                </div>
                                <div class="md:col-span-3 flex items-end">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="status" value="1" id="cat-status-{{ $category->id }}" @checked($category->status)>
                                        <label class="form-check-label small text-slate-600" for="cat-status-{{ $category->id }}">{{ __('shop.admin.active') }}</label>
                                    </div>
                                </div>
                                <div class="md:col-span-6">
                                    <label class="form-label small text-slate-600">{{ __('shop.admin.description_en') }}</label>
                                    <textarea name="description" rows="2" class="form-control form-control-sm">{{ $category->description }}</textarea>
                                </div>
                                <div class="md:col-span-6">
                                    <label class="form-label small text-slate-600">{{ __('shop.admin.description_ar') }}</label>
                                    <textarea name="description_ar" rows="2" class="form-control form-control-sm">{{ $category->description_ar }}</textarea>
                                </div>
                                <div class="md:col-span-12">
                                    <button type="submit" class="btn btn-shop btn-sm">{{ __('shop.admin.save_changes') }}</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-slate-600">{{ __('shop.admin.no_categories') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-body">
        {{ $categories->links() }}
    </div>
</div>
@endsection
