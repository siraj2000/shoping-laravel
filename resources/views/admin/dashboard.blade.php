@extends('layouts.shop')

@section('title', __('shop.admin.title', ['brand' => __('shop.brand')]))

@push('styles')
<style>
    .admin-create-card {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-radius: 1.75rem;
        overflow: hidden;
    }
    .admin-form-section {
        border: 1px solid #e5e7eb;
        border-radius: 1.25rem;
        padding: 1.25rem;
        background: #fff;
        height: 100%;
    }
    .admin-form-section-title {
        font-size: 0.95rem;
        font-weight: 700;
        margin-bottom: 0.25rem;
    }
    .admin-form-section-subtitle {
        font-size: 0.82rem;
        color: #64748b;
        margin-bottom: 1rem;
    }
    .admin-flag-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 0.75rem;
    }
    .admin-flag-card {
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        padding: 0.85rem 1rem;
        background: #fff;
    }
    .admin-flag-card .form-check {
        margin-bottom: 0;
    }
    .admin-submit-bar {
        border-top: 1px solid #e9ecef;
        padding-top: 1rem;
        margin-top: 0.5rem;
    }
    .admin-checklist {
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        padding: 1rem;
        background: #fff;
        max-height: 240px;
        overflow-y: auto;
    }
    .admin-checklist-group {
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        padding: 1rem;
        background: #fff;
    }
    .admin-checklist-group[hidden] {
        display: none !important;
    }
    .admin-checklist-group + .admin-checklist-group {
        margin-top: 0.75rem;
    }
    .admin-value-label {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
    }
    .admin-color-swatch {
        width: 0.95rem;
        height: 0.95rem;
        border-radius: 999px;
        border: 1px solid rgba(17, 24, 39, 0.18);
        flex: 0 0 auto;
        display: inline-block;
    }
</style>
@endpush

@section('content')
<section class="mb-6 rounded-[2rem] border border-slate-200/80 bg-white px-6 py-8 shadow-sm sm:px-8">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <div class="mb-2 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Admin workspace</div>
            <h1 class="h3 fw-bold mb-1">{{ __('shop.admin.heading') }}</h1>
            <p class="text-secondary mb-0">{{ __('shop.admin.subheading') }}</p>
        </div>
        <a href="{{ route('home') }}" class="btn btn-outline-secondary">{{ __('shop.admin.back') }}</a>
    </div>
</section>

<ul class="nav nav-pills mb-4 gap-2">
    <li class="nav-item"><a class="nav-link active" href="{{ route('admin.dashboard') }}">{{ __('shop.admin.products_tab') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.attributes') }}">{{ __('shop.admin.attributes_tab') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.categories') }}">{{ __('shop.admin.categories_tab') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.orders') }}">{{ __('shop.admin.orders_tab') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.users') }}">{{ __('shop.admin.users_tab') }}</a></li>
</ul>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="get" action="{{ route('admin.dashboard') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small">{{ __('shop.admin.search') }}</label>
                <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('shop.admin.search_ph') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small">{{ __('shop.admin.category') }}</label>
                <select name="category_id" class="form-select">
                    <option value="">{{ __('shop.admin.all_categories') }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>{{ $category->localName() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">{{ __('shop.admin.status') }}</label>
                <select name="status" class="form-select">
                    <option value="">{{ __('shop.admin.all_status') }}</option>
                    <option value="active" @selected(request('status') === 'active')>{{ __('shop.admin.active') }}</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>{{ __('shop.admin.inactive') }}</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-outline-secondary flex-fill">{{ __('shop.admin.filter_btn') }}</button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-light border flex-fill">{{ __('shop.admin.clear_btn') }}</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4 admin-create-card">
    <div class="card-header bg-white py-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="h6 fw-bold mb-1">{{ __('shop.admin.add_product') }}</h2>
                <p class="small text-secondary mb-0">{{ __('shop.admin.subheading') }}</p>
            </div>
            <span class="badge rounded-pill text-bg-light border">{{ __('shop.admin.products_tab') }}</span>
        </div>
    </div>
    <div class="card-body">
        <form method="post" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="row g-3" novalidate>
            @csrf
            <div class="col-lg-6">
                <div class="admin-form-section">
                    <div class="admin-form-section-title">{{ __('shop.admin.product') }}</div>
                    <div class="admin-form-section-subtitle">{{ __('shop.admin.create_product_identity_help') }}</div>
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">{{ __('shop.admin.category') }}</label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">{{ __('shop.admin.select_category') }}</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->localName() }}</option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('shop.admin.name_en') }}</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('shop.admin.name_ar') }}</label>
                            <input type="text" name="name_ar" value="{{ old('name_ar') }}" class="form-control @error('name_ar') is-invalid @enderror">
                            @error('name_ar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('shop.admin.color_en') }}</label>
                            <input type="text" name="color" value="{{ old('color') }}" class="form-control @error('color') is-invalid @enderror">
                            @error('color')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('shop.admin.color_ar') }}</label>
                            <input type="text" name="color_ar" value="{{ old('color_ar') }}" class="form-control @error('color_ar') is-invalid @enderror">
                            @error('color_ar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="admin-form-section">
                    <div class="admin-form-section-title">{{ __('shop.admin.price') }} & {{ __('shop.admin.stock') }}</div>
                    <div class="admin-form-section-subtitle">{{ __('shop.admin.create_product_pricing_help') }}</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">{{ __('shop.admin.price') }}</label>
                            <input type="number" step="0.01" min="0" name="price" value="{{ old('price') }}" class="form-control @error('price') is-invalid @enderror" required>
                            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('shop.admin.old_price') }}</label>
                            <input type="number" step="0.01" min="0" name="old_price" value="{{ old('old_price') }}" class="form-control @error('old_price') is-invalid @enderror">
                            @error('old_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('shop.admin.quantity') }}</label>
                            <input type="number" min="0" name="quantity" value="{{ old('quantity', 0) }}" class="form-control @error('quantity') is-invalid @enderror" required>
                            @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('shop.admin.image_url') }}</label>
                            <input type="text" name="image" value="{{ old('image') }}" class="form-control @error('image') is-invalid @enderror">
                            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('shop.admin.image_file') }}</label>
                            <input type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp,.gif,.svg" class="form-control @error('image_file') is-invalid @enderror">
                            @error('image_file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="small text-muted mt-1">{{ __('shop.admin.image_upload_hint') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="admin-form-section">
                    <div class="admin-form-section-title">{{ __('shop.admin.status') }} & Options</div>
                    <div class="admin-form-section-subtitle">{{ __('shop.admin.create_product_options_help') }}</div>
                    <div class="admin-flag-grid">
                        <div class="admin-flag-card">
                            <div class="form-check">
                                <input type="checkbox" name="featured" value="1" class="form-check-input" id="featuredNew" @checked(old('featured'))>
                                <label for="featuredNew" class="form-check-label">{{ __('shop.admin.featured') }}</label>
                            </div>
                        </div>
                        <div class="admin-flag-card">
                            <div class="form-check">
                                <input type="checkbox" name="status" value="1" class="form-check-input" id="statusNew" @checked(old('status', true))>
                                <label for="statusNew" class="form-check-label">{{ __('shop.admin.active') }}</label>
                            </div>
                        </div>
                        <div class="admin-flag-card">
                            <div class="form-check">
                                <input type="checkbox" name="has_variants" value="1" class="form-check-input" id="hasVariantsNew" @checked(old('has_variants'))>
                                <label for="hasVariantsNew" class="form-check-label">{{ __('shop.admin.has_variants') }}</label>
                            </div>
                        </div>
                    </div>
                    @error('has_variants')<div class="invalid-feedback d-block mt-2">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="col-lg-6 js-variant-toggle-target" data-visible="@json((bool) old('has_variants'))">
                <div class="admin-form-section">
                    <div class="admin-form-section-title">{{ __('shop.admin.product_attributes') }}</div>
                    <div class="admin-form-section-subtitle">Select which attributes this product can use.</div>
                    <div class="admin-checklist @error('attribute_ids') border-danger @enderror">
                        @foreach ($attributes as $attribute)
                            <div class="form-check">
                                <input
                                    type="checkbox"
                                    name="attribute_ids[]"
                                    value="{{ $attribute->id }}"
                                    class="form-check-input js-product-attribute-checkbox"
                                    data-product-id="new"
                                    id="new-attribute-{{ $attribute->id }}"
                                    @checked(in_array((string) $attribute->id, array_map('strval', old('attribute_ids', [])), true))
                                >
                                <label class="form-check-label" for="new-attribute-{{ $attribute->id }}">{{ $attribute->localName() }}</label>
                            </div>
                        @endforeach
                    </div>
                    @error('attribute_ids')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="small text-muted mt-2">{{ __('shop.admin.checkbox_hint') }}</div>
                </div>
            </div>

            <div class="col-lg-6 js-variant-toggle-target" data-visible="@json((bool) old('has_variants'))">
                <div class="admin-form-section">
                    <div class="admin-form-section-title">{{ __('shop.admin.attribute_preset_values') }}</div>
                    <div class="admin-form-section-subtitle">{{ __('shop.admin.attribute_preset_values_help') }}</div>
                    <div class="admin-checklist">
                        @foreach ($attributes as $attribute)
                            <div class="admin-checklist-group js-preset-value-group" data-product-id="new" data-attribute-id="{{ $attribute->id }}">
                                <div class="fw-semibold small mb-2">{{ $attribute->localName() }}</div>
                                @forelse ($attribute->presetValues as $value)
                                    <div class="form-check">
                                        <input
                                            type="checkbox"
                                            name="preset_value_ids[]"
                                            value="{{ $value->id }}"
                                            class="form-check-input"
                                            id="new-preset-value-{{ $value->id }}"
                                            @checked(in_array((string) $value->id, array_map('strval', old('preset_value_ids', [])), true))
                                        >
                                        <label class="form-check-label" for="new-preset-value-{{ $value->id }}">
                                            <span class="admin-value-label">
                                                @if (\App\Support\AttributePresetOptions::isColorAttribute($attribute->slug))
                                                    <span class="admin-color-swatch" style="background: {{ \App\Support\AttributePresetOptions::colorHex($value->value) }};"></span>
                                                @endif
                                                <span>{{ $value->value }}</span>
                                            </span>
                                        </label>
                                    </div>
                                @empty
                                    <div class="small text-secondary">{{ __('shop.admin.no_values') }}</div>
                                @endforelse
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="admin-form-section">
                    <div class="admin-form-section-title">{{ __('shop.admin.description_en') }}</div>
                    <div class="admin-form-section-subtitle">{{ __('shop.admin.create_product_description_help') }}</div>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">{{ __('shop.admin.description_en') }}</label>
                            <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ __('shop.admin.description_ar') }}</label>
                            <textarea name="description_ar" rows="4" class="form-control @error('description_ar') is-invalid @enderror">{{ old('description_ar') }}</textarea>
                            @error('description_ar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 admin-submit-bar d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="small text-secondary">{{ __('shop.admin.create_product_submit_help') }}</div>
                <button type="submit" class="btn btn-shop">{{ __('shop.admin.create_btn') }}</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h2 class="h6 fw-bold mb-0">{{ __('shop.admin.products_list') }}</h2>
        <span class="small text-secondary">{{ __('shop.admin.total_products', ['count' => $products->total()]) }}</span>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light small text-uppercase text-secondary">
                <tr>
                    <th>{{ __('shop.admin.product') }}</th>
                    <th>{{ __('shop.admin.price') }}</th>
                    <th>{{ __('shop.admin.stock') }}</th>
                    <th>{{ __('shop.admin.status') }}</th>
                    <th class="text-end">{{ __('shop.admin.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <x-product-thumb :product="$product" class="rounded border" style="width:42px;height:42px;object-fit:cover;" />
                                <div>
                                    <div class="fw-semibold">{{ $product->name }}</div>
                                    <div class="small text-secondary">{{ $product->category?->localName() }}</div>
                                    <div class="small text-muted">{{ __('shop.admin.variants_count', ['count' => $product->variants->count()]) }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="fw-semibold">${{ number_format((float) $product->price, 2) }}</span>
                            @if ($product->old_price)
                                <div class="small text-muted text-decoration-line-through">${{ number_format((float) $product->old_price, 2) }}</div>
                            @endif
                        </td>
                        <td>{{ $product->quantity }}</td>
                        <td>
                            <span class="badge {{ $product->status ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                {{ $product->status ? __('shop.admin.active') : __('shop.admin.inactive') }}
                            </span>
                            @if ($product->featured)
                                <span class="badge bg-info-subtle text-info ms-1">{{ __('shop.admin.featured') }}</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#edit-{{ $product->id }}">
                                {{ __('shop.admin.edit') }}
                            </button>
                            <form method="post" action="{{ route('admin.products.destroy', $product) }}" class="d-inline" onsubmit="return confirm(@json(__('shop.admin.delete_confirm')));">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('shop.admin.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                    <tr class="collapse" id="edit-{{ $product->id }}">
                        <td colspan="5" class="bg-light">
                            <form method="post" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="row g-2">
                                @csrf
                                @method('PATCH')
                                <div class="col-md-3">
                                    <label class="form-label small">{{ __('shop.admin.category') }}</label>
                                    <select name="category_id" class="form-select form-select-sm" required>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" @selected($product->category_id === $category->id)>{{ $category->localName() }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small">{{ __('shop.admin.name_en') }}</label>
                                    <input type="text" name="name" value="{{ $product->name }}" class="form-control form-control-sm" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small">{{ __('shop.admin.name_ar') }}</label>
                                    <input type="text" name="name_ar" value="{{ $product->name_ar }}" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small">{{ __('shop.admin.image_url') }}</label>
                                    <input type="text" name="image" value="{{ $product->image }}" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small">{{ __('shop.admin.image_file') }}</label>
                                    <input type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp,.gif,.svg" class="form-control form-control-sm">
                                    <div class="small text-muted mt-1">{{ __('shop.admin.image_upload_hint') }}</div>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small">{{ __('shop.admin.price') }}</label>
                                    <input type="number" step="0.01" min="0" name="price" value="{{ $product->price }}" class="form-control form-control-sm" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small">{{ __('shop.admin.old_price') }}</label>
                                    <input type="number" step="0.01" min="0" name="old_price" value="{{ $product->old_price }}" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small">{{ __('shop.admin.quantity') }}</label>
                                    <input type="number" min="0" name="quantity" value="{{ $product->quantity }}" class="form-control form-control-sm" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small">{{ __('shop.admin.color_en') }}</label>
                                    <input type="text" name="color" value="{{ $product->color }}" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small">{{ __('shop.admin.color_ar') }}</label>
                                    <input type="text" name="color_ar" value="{{ $product->color_ar }}" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-4 d-flex align-items-end gap-3 flex-wrap">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="featured" value="1" id="featured-{{ $product->id }}" @checked($product->featured)>
                                        <label class="form-check-label small" for="featured-{{ $product->id }}">{{ __('shop.admin.featured') }}</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="status" value="1" id="status-{{ $product->id }}" @checked($product->status)>
                                        <label class="form-check-label small" for="status-{{ $product->id }}">{{ __('shop.admin.active') }}</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="has_variants" value="1" id="has-variants-{{ $product->id }}" @checked($product->has_variants)>
                                        <label class="form-check-label small" for="has-variants-{{ $product->id }}">{{ __('shop.admin.has_variants') }}</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small">{{ __('shop.admin.description_en') }}</label>
                                    <textarea name="description" rows="2" class="form-control form-control-sm">{{ $product->description }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small">{{ __('shop.admin.description_ar') }}</label>
                                    <textarea name="description_ar" rows="2" class="form-control form-control-sm">{{ $product->description_ar }}</textarea>
                                </div>
                                <div class="col-md-6 js-variant-toggle-target" data-visible="@json((bool) $product->has_variants)">
                                    <label class="form-label small">{{ __('shop.admin.product_attributes') }}</label>
                                    <div class="admin-checklist">
                                        @foreach ($attributes as $attribute)
                                            <div class="form-check">
                                                <input
                                                    type="checkbox"
                                                    name="attribute_ids[]"
                                                    value="{{ $attribute->id }}"
                                                    class="form-check-input js-product-attribute-checkbox"
                                                    data-product-id="{{ $product->id }}"
                                                    id="product-{{ $product->id }}-attribute-{{ $attribute->id }}"
                                                    @checked($product->attributes->contains('id', $attribute->id))
                                                >
                                                <label class="form-check-label" for="product-{{ $product->id }}-attribute-{{ $attribute->id }}">{{ $attribute->localName() }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                    @error('has_variants')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    <div class="small text-muted mt-1">{{ __('shop.admin.checkbox_hint') }}</div>
                                </div>
                                <div class="col-md-6 js-variant-toggle-target" data-visible="@json((bool) $product->has_variants)">
                                    <label class="form-label small">{{ __('shop.admin.attribute_preset_values') }}</label>
                                    <div class="admin-checklist">
                                        @foreach ($attributes as $attribute)
                                            <div class="admin-checklist-group js-preset-value-group" data-product-id="{{ $product->id }}" data-attribute-id="{{ $attribute->id }}">
                                                <div class="fw-semibold small mb-2">{{ $attribute->localName() }}</div>
                                                @forelse ($attribute->presetValues as $value)
                                                    @php
                                                        $selectedPreset = $product->attributeValues->contains(fn ($productValue) => $productValue->attribute_id === $attribute->id && mb_strtolower($productValue->value) === mb_strtolower($value->value));
                                                    @endphp
                                                    <div class="form-check">
                                                        <input
                                                            type="checkbox"
                                                            name="preset_value_ids[]"
                                                            value="{{ $value->id }}"
                                                            class="form-check-input"
                                                            id="product-{{ $product->id }}-preset-value-{{ $value->id }}"
                                                            @checked($selectedPreset)
                                                        >
                                                        <label class="form-check-label" for="product-{{ $product->id }}-preset-value-{{ $value->id }}">
                                                            <span class="admin-value-label">
                                                                @if (\App\Support\AttributePresetOptions::isColorAttribute($attribute->slug))
                                                                    <span class="admin-color-swatch" style="background: {{ \App\Support\AttributePresetOptions::colorHex($value->value) }};"></span>
                                                                @endif
                                                                <span>{{ $value->value }}</span>
                                                            </span>
                                                        </label>
                                                    </div>
                                                @empty
                                                    <div class="small text-secondary">{{ __('shop.admin.no_values') }}</div>
                                                @endforelse
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="small text-muted mt-1">{{ __('shop.admin.attribute_preset_values_help') }}</div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-shop btn-sm">{{ __('shop.admin.save_changes') }}</button>
                                </div>
                            </form>

                            <div class="js-variant-toggle-target" data-visible="@json((bool) $product->has_variants)">
                                <hr class="my-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h3 class="h6 fw-bold mb-0">{{ __('shop.admin.product_attribute_values_title') }}</h3>
                                </div>

                                <form method="post" action="{{ route('admin.product-attribute-values.store', $product) }}" enctype="multipart/form-data" class="row g-2 mb-3 border rounded p-2 bg-white">
                                    @csrf
                                    <div class="col-md-3">
                                        <label class="form-label small">{{ __('shop.admin.attribute_name') }}</label>
                                        <select name="attribute_id" class="form-select form-select-sm" required>
                                            <option value="">{{ __('shop.admin.select_attribute') }}</option>
                                            @foreach ($product->attributes as $attribute)
                                                <option value="{{ $attribute->id }}">{{ $attribute->localName() }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">{{ __('shop.admin.value') }}</label>
                                        <input type="text" name="value" class="form-control form-control-sm" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small">{{ __('shop.admin.extra_price') }}</label>
                                        <input type="number" step="0.01" name="extra_price" value="0" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small">{{ __('shop.admin.image_url') }}</label>
                                        <input type="text" name="image" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small">{{ __('shop.admin.image_file') }}</label>
                                        <input type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp,.gif,.svg" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-3 d-flex align-items-end justify-content-between">
                                        <div class="small text-muted">{{ __('shop.admin.product_attribute_value_image_help') }}</div>
                                        <button type="submit" class="btn btn-outline-primary btn-sm">{{ __('shop.admin.add_value_btn') }}</button>
                                    </div>
                                </form>

                                @php
                                    $productValuesByAttribute = $product->attributeValues
                                        ->sortBy(fn ($value) => ($value->attribute->name ?? '').'|'.$value->value)
                                        ->groupBy('attribute_id');
                                @endphp

                                @if ($productValuesByAttribute->isEmpty())
                                    <div class="small text-secondary mb-3">{{ __('shop.admin.no_product_attribute_values') }}</div>
                                @else
                                    <div class="table-responsive mb-3">
                                        <table class="table table-sm align-middle mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>{{ __('shop.admin.attribute_name') }}</th>
                                                    <th>{{ __('shop.admin.value') }}</th>
                                                    <th>{{ __('shop.admin.extra_price') }}</th>
                                                    <th>{{ __('shop.admin.image') }}</th>
                                                    <th class="text-end">{{ __('shop.admin.actions') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($productValuesByAttribute as $attributeId => $values)
                                                    @foreach ($values as $value)
                                                        <tr>
                                                    <td>{{ $value->attribute->localName() }}</td>
                                                            <td>{{ $value->value }}</td>
                                                            <td>${{ number_format((float) $value->extra_price, 2) }}</td>
                                                            <td>
                                                                @if (filled($value->image))
                                                                    <a href="{{ $value->imageUrl() }}" target="_blank" class="small text-decoration-none">{{ __('shop.admin.view_image') }}</a>
                                                                @else
                                                                    <span class="small text-secondary">{{ __('shop.admin.uses_main_product_image') }}</span>
                                                                @endif
                                                            </td>
                                                            <td class="text-end">
                                                                <form method="post" action="{{ route('admin.product-attribute-values.update', $value) }}" enctype="multipart/form-data" class="d-inline-flex gap-1">
                                                                    @csrf
                                                                    @method('PATCH')
                                                                    <input type="text" name="value" value="{{ $value->value }}" class="form-control form-control-sm" style="width: 160px;" required>
                                                                    <input type="number" step="0.01" name="extra_price" value="{{ (float) $value->extra_price }}" class="form-control form-control-sm" style="width: 120px;">
                                                                    <input type="text" name="image" value="{{ $value->image }}" class="form-control form-control-sm" style="width: 180px;" placeholder="{{ __('shop.admin.image_url') }}">
                                                                    <input type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp,.gif,.svg" class="form-control form-control-sm" style="width: 180px;">
                                                                    <button type="submit" class="btn btn-sm btn-outline-secondary">{{ __('shop.admin.save_changes') }}</button>
                                                                </form>
                                                                <form method="post" action="{{ route('admin.product-attribute-values.destroy', $value) }}" class="d-inline" onsubmit="return confirm(@json(__('shop.admin.delete_confirm')));">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('shop.admin.delete') }}</button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif

                                <hr class="my-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h3 class="h6 fw-bold mb-0">{{ __('shop.admin.variants_title') }}</h3>
                                </div>

                                <form method="post" action="{{ route('admin.variants.store', $product) }}" enctype="multipart/form-data" class="row g-2 mb-3 border rounded p-2 bg-white">
                                    @csrf
                                    <div class="col-md-2">
                                        <label class="form-label small">{{ __('shop.admin.sku') }}</label>
                                        <input type="text" name="sku" class="form-control form-control-sm" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small">{{ __('shop.admin.price') }}</label>
                                        <input
                                            type="text"
                                            class="form-control form-control-sm js-variant-price-preview"
                                            data-product-id="{{ $product->id }}"
                                            data-base-price="{{ number_format((float) ($product->base_price ?? $product->price), 2, '.', '') }}"
                                            data-auto-prefix="{{ __('shop.admin.auto_prefix') }}"
                                            value="{{ __('shop.admin.auto_price_label', ['price' => '$'.number_format((float) ($product->base_price ?? $product->price), 2)]) }}"
                                            readonly
                                        >
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small">{{ __('shop.admin.sale_price') }}</label>
                                        <input type="number" step="0.01" min="0" name="sale_price" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small">{{ __('shop.admin.stock') }}</label>
                                        <input type="number" min="0" name="stock" class="form-control form-control-sm" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small">{{ __('shop.admin.image_url') }}</label>
                                        <input type="text" name="image" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small">{{ __('shop.admin.image_file') }}</label>
                                        <input type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp,.gif,.svg" class="form-control form-control-sm">
                                        <div class="small text-muted mt-1">{{ __('shop.admin.image_upload_hint') }}</div>
                                    </div>
                                    <div class="col-md-8">
                                        <label class="form-label small">{{ __('shop.admin.variant_attributes') }}</label>
                                        <div class="admin-checklist">
                                            @foreach ($product->attributes as $attribute)
                                                <div class="admin-checklist-group js-variant-value-group" data-product-id="{{ $product->id }}" data-attribute-id="{{ $attribute->id }}">
                                                    <div class="fw-semibold small mb-2">{{ $attribute->localName() }}</div>
                                                    @foreach ($product->attributeValues->where('attribute_id', $attribute->id) as $value)
                                                        <div class="form-check">
                                                            <input
                                                                type="checkbox"
                                                                name="attribute_value_ids[]"
                                                                value="{{ $value->id }}"
                                                                class="form-check-input js-variant-value-checkbox"
                                                                data-product-id="{{ $product->id }}"
                                                                data-attribute-id="{{ $attribute->id }}"
                                                                data-extra-price="{{ number_format((float) $value->extra_price, 2, '.', '') }}"
                                                                id="variant-new-{{ $product->id }}-value-{{ $value->id }}"
                                                            >
                                                            <label class="form-check-label" for="variant-new-{{ $product->id }}-value-{{ $value->id }}">
                                                                <span class="admin-value-label">
                                                                    @if (\App\Support\AttributePresetOptions::isColorAttribute($attribute->slug))
                                                                        <span class="admin-color-swatch" style="background: {{ \App\Support\AttributePresetOptions::colorHex($value->value) }};"></span>
                                                                    @endif
                                                                    <span>{{ $value->value }}</span>
                                                                </span>
                                                                @if ((float) $value->extra_price !== 0.0)
                                                                    ({{ (float) $value->extra_price > 0 ? '+' : '' }}${{ number_format((float) $value->extra_price, 2) }})
                                                                @endif
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="small text-muted mt-1">{{ __('shop.admin.auto_price_help') }} {{ __('shop.admin.checkbox_hint') }}</div>
                                    </div>
                                    <div class="col-md-4 d-flex align-items-end justify-content-between">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" name="is_active" value="1" id="variant-active-new-{{ $product->id }}" checked>
                                            <label class="form-check-label small" for="variant-active-new-{{ $product->id }}">{{ __('shop.admin.active') }}</label>
                                        </div>
                                        <button type="submit" class="btn btn-outline-primary btn-sm">{{ __('shop.admin.variant_create_btn') }}</button>
                                    </div>
                                </form>

                                @if ($product->variants->isEmpty())
                                    <div class="small text-secondary">{{ __('shop.admin.no_variants') }}</div>
                                @else
                                    <div class="table-responsive">
                                        <table class="table table-sm align-middle mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>{{ __('shop.admin.sku') }}</th>
                                                    <th>{{ __('shop.admin.variant_attributes') }}</th>
                                                    <th>{{ __('shop.admin.price') }}</th>
                                                    <th>{{ __('shop.admin.stock') }}</th>
                                                    <th>{{ __('shop.admin.status') }}</th>
                                                    <th class="text-end">{{ __('shop.admin.actions') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($product->variants as $variant)
                                                    <tr>
                                                        <td>{{ $variant->sku }}</td>
                                                        <td>{{ $variant->optionSummary() ?: '-' }}</td>
                                                        <td>
                                                            ${{ number_format((float) $variant->price, 2) }}
                                                            @if ($variant->sale_price)
                                                                <div class="small text-success">${{ number_format((float) $variant->sale_price, 2) }}</div>
                                                            @endif
                                                        </td>
                                                        <td>{{ $variant->stock }}</td>
                                                        <td>
                                                            <span class="badge {{ $variant->is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                                                {{ $variant->is_active ? __('shop.admin.active') : __('shop.admin.inactive') }}
                                                            </span>
                                                        </td>
                                                        <td class="text-end">
                                                            <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#variant-edit-{{ $variant->id }}">
                                                                {{ __('shop.admin.edit') }}
                                                            </button>
                                                            <form method="post" action="{{ route('admin.variants.destroy', $variant) }}" class="d-inline" onsubmit="return confirm(@json(__('shop.admin.delete_confirm')));">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('shop.admin.delete') }}</button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                    <tr class="collapse" id="variant-edit-{{ $variant->id }}">
                                                        <td colspan="6" class="bg-white">
                                                            <form method="post" action="{{ route('admin.variants.update', $variant) }}" enctype="multipart/form-data" class="row g-2">
                                                                @csrf
                                                                @method('PATCH')
                                                                <div class="col-md-2">
                                                                    <label class="form-label small">{{ __('shop.admin.sku') }}</label>
                                                                    <input type="text" name="sku" value="{{ $variant->sku }}" class="form-control form-control-sm" required>
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <label class="form-label small">{{ __('shop.admin.price') }}</label>
                                                                    <input
                                                                        type="text"
                                                                        class="form-control form-control-sm js-variant-price-preview"
                                                                        data-product-id="{{ $product->id }}"
                                                                        data-base-price="{{ number_format((float) ($product->base_price ?? $product->price), 2, '.', '') }}"
                                                                        data-auto-prefix="{{ __('shop.admin.auto_prefix') }}"
                                                                        value="{{ __('shop.admin.auto_price_label', ['price' => '$'.number_format((float) $variant->price, 2)]) }}"
                                                                        readonly
                                                                    >
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <label class="form-label small">{{ __('shop.admin.sale_price') }}</label>
                                                                    <input type="number" step="0.01" min="0" name="sale_price" value="{{ $variant->sale_price }}" class="form-control form-control-sm">
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <label class="form-label small">{{ __('shop.admin.stock') }}</label>
                                                                    <input type="number" min="0" name="stock" value="{{ $variant->stock }}" class="form-control form-control-sm" required>
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <label class="form-label small">{{ __('shop.admin.image_url') }}</label>
                                                                    <input type="text" name="image" value="{{ $variant->image }}" class="form-control form-control-sm">
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <label class="form-label small">{{ __('shop.admin.image_file') }}</label>
                                                                    <input type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp,.gif,.svg" class="form-control form-control-sm">
                                                                    <div class="small text-muted mt-1">{{ __('shop.admin.image_upload_hint') }}</div>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <label class="form-label small">{{ __('shop.admin.variant_attributes') }}</label>
                                                                    <div class="admin-checklist">
                                                                        @foreach ($product->attributes as $attribute)
                                                                            <div class="admin-checklist-group js-variant-value-group" data-product-id="{{ $product->id }}" data-attribute-id="{{ $attribute->id }}">
                                                                                <div class="fw-semibold small mb-2">{{ $attribute->localName() }}</div>
                                                                                @foreach ($product->attributeValues->where('attribute_id', $attribute->id) as $value)
                                                                                    <div class="form-check">
                                                                                        <input
                                                                                            type="checkbox"
                                                                                            name="attribute_value_ids[]"
                                                                                            value="{{ $value->id }}"
                                                                                            class="form-check-input js-variant-value-checkbox"
                                                                                            data-product-id="{{ $product->id }}"
                                                                                            data-attribute-id="{{ $attribute->id }}"
                                                                                            data-extra-price="{{ number_format((float) $value->extra_price, 2, '.', '') }}"
                                                                                            id="variant-{{ $variant->id }}-value-{{ $value->id }}"
                                                                                            @checked($variant->attributeValues->contains('id', $value->id))
                                                                                        >
                                                                                        <label class="form-check-label" for="variant-{{ $variant->id }}-value-{{ $value->id }}">
                                                                                            <span class="admin-value-label">
                                                                                                @if (\App\Support\AttributePresetOptions::isColorAttribute($attribute->slug))
                                                                                                    <span class="admin-color-swatch" style="background: {{ \App\Support\AttributePresetOptions::colorHex($value->value) }};"></span>
                                                                                                @endif
                                                                                                <span>{{ $value->value }}</span>
                                                                                            </span>
                                                                                            @if ((float) $value->extra_price !== 0.0)
                                                                                                ({{ (float) $value->extra_price > 0 ? '+' : '' }}${{ number_format((float) $value->extra_price, 2) }})
                                                                                            @endif
                                                                                        </label>
                                                                                    </div>
                                                                                @endforeach
                                                                            </div>
                                                                        @endforeach
                                                                    </div>
                                                                    <div class="small text-muted mt-1">{{ __('shop.admin.auto_price_help') }} {{ __('shop.admin.checkbox_hint') }}</div>
                                                                </div>
                                                                <div class="col-md-4 d-flex align-items-end justify-content-between">
                                                                    <div class="form-check">
                                                                        <input type="checkbox" class="form-check-input" name="is_active" value="1" id="variant-active-{{ $variant->id }}" @checked($variant->is_active)>
                                                                        <label class="form-check-label small" for="variant-active-{{ $variant->id }}">{{ __('shop.admin.active') }}</label>
                                                                    </div>
                                                                    <button type="submit" class="btn btn-shop btn-sm">{{ __('shop.admin.save_changes') }}</button>
                                                                </div>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-secondary py-4">{{ __('shop.admin.no_products') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-body">
        {{ $products->links() }}
    </div>
</div>
@endsection

@push('scripts')
<script>
    (() => {
        const toggleVariantSections = (scope) => {
            const checkbox = scope.querySelector('input[name="has_variants"]');
            if (!checkbox) return;

            const visible = checkbox.checked;
            scope.querySelectorAll('.js-variant-toggle-target').forEach((target) => {
                target.style.display = visible ? '' : 'none';
            });
        };

        const getSelectedAttributeIds = (productId) =>
            Array.from(document.querySelectorAll(`.js-product-attribute-checkbox[data-product-id="${productId}"]:checked`))
                .map((input) => String(input.value));

        const refreshVariantValueSelects = (productId) => {
            const selectedAttrIds = getSelectedAttributeIds(productId);
            const presetGroups = document.querySelectorAll(`.js-preset-value-group[data-product-id="${productId}"]`);
            const groups = document.querySelectorAll(`.js-variant-value-group[data-product-id="${productId}"]`);

            presetGroups.forEach((group) => {
                const attrId = String(group.dataset.attributeId || '');
                const allowed = selectedAttrIds.includes(attrId);
                group.hidden = !allowed;

                if (!allowed) {
                    group.querySelectorAll('input[type="checkbox"]').forEach((checkbox) => {
                        checkbox.checked = false;
                    });
                }
            });

            groups.forEach((group) => {
                const attrId = String(group.dataset.attributeId || '');
                const allowed = selectedAttrIds.includes(attrId);
                group.hidden = !allowed;

                if (!allowed) {
                    group.querySelectorAll('.js-variant-value-checkbox').forEach((checkbox) => {
                        checkbox.checked = false;
                    });
                }
            });

            document.querySelectorAll(`.js-variant-price-preview[data-product-id="${productId}"]`).forEach((preview) => {
                refreshVariantPricePreviewForForm(preview.closest('form'));
            });
        };

        const refreshVariantPricePreviewForForm = (form) => {
            if (!form) return;

            const preview = form.querySelector('.js-variant-price-preview');
            if (!preview) return;

            const basePrice = parseFloat(preview.dataset.basePrice || '0');
            const extras = Array.from(form.querySelectorAll('.js-variant-value-checkbox:checked'))
                .reduce((sum, input) => sum + parseFloat(input.dataset.extraPrice || '0'), 0);
            const total = (basePrice + extras).toFixed(2);
            const prefix = preview.dataset.autoPrefix || 'Auto';
            preview.value = `${prefix}: $${total}`;
        };

        document.querySelectorAll('.js-product-attribute-checkbox').forEach((input) => {
            const productId = input.dataset.productId;
            if (!productId) return;

            input.addEventListener('change', () => refreshVariantValueSelects(productId));
            refreshVariantValueSelects(productId);
        });

        document.querySelectorAll('form').forEach((form) => {
            const checkbox = form.querySelector('input[name="has_variants"]');
            if (!checkbox) return;

            checkbox.addEventListener('change', () => toggleVariantSections(form));
            toggleVariantSections(form);
        });

        document.querySelectorAll('.js-variant-value-checkbox').forEach((input) => {
            const productId = input.dataset.productId;
            if (!productId) return;
            input.addEventListener('change', () => refreshVariantPricePreviewForForm(input.closest('form')));
            refreshVariantPricePreviewForForm(input.closest('form'));
        });
    })();
</script>
@endpush
