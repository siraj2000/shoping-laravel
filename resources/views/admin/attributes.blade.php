@extends('layouts.shop')

@php
    use App\Support\AttributePresetOptions;
@endphp

@section('title', __('shop.admin.attributes_title', ['brand' => __('shop.brand')]))

@push('styles')
<style>
    .color-chip-list {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .color-chip-input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .color-chip-label {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.45rem 0.7rem;
        border: 1px solid #d7dbe7;
        border-radius: 999px;
        background: #fff;
        cursor: pointer;
        transition: 0.2s ease;
        font-size: 0.875rem;
    }

    .color-chip-input:checked + .color-chip-label {
        border-color: #111827;
        box-shadow: 0 0 0 2px rgba(17, 24, 39, 0.08);
        background: #f8fafc;
    }

    .color-swatch {
        width: 1rem;
        height: 1rem;
        border-radius: 999px;
        border: 1px solid rgba(17, 24, 39, 0.16);
        flex: 0 0 auto;
        display: inline-block;
    }

    .color-value {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
    }

    .color-selection-count {
        font-size: 0.82rem;
        color: #6b7280;
        margin-bottom: 0.75rem;
    }
</style>
@endpush

@section('content')
@php
    $renderValueLabel = function (string $attributeSlug, string $value) {
        if (! AttributePresetOptions::isColorAttribute($attributeSlug)) {
            return $value;
        }

        $swatch = '<span class="color-swatch" style="background: '.e(AttributePresetOptions::colorHex($value)).';"></span>';

        return $swatch.'<span>'.e($value).'</span>';
    };
@endphp

<section class="mb-6 rounded-[2rem] border border-slate-200/80 bg-white px-6 py-8 shadow-sm sm:px-8">
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <div class="mb-2 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Admin workspace</div>
        <h1 class="h3 fw-bold mb-1">{{ __('shop.admin.attributes_tab') }}</h1>
        <p class="text-secondary mb-0">{{ __('shop.admin.attributes_presets_sub') }}</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">{{ __('shop.admin.back_products') }}</a>
</div>
</section>

<ul class="nav nav-pills mb-4 gap-2">
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">{{ __('shop.admin.products_tab') }}</a></li>
    <li class="nav-item"><a class="nav-link active" href="{{ route('admin.attributes') }}">{{ __('shop.admin.attributes_tab') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.categories') }}">{{ __('shop.admin.categories_tab') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.orders') }}">{{ __('shop.admin.orders_tab') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.users') }}">{{ __('shop.admin.users_tab') }}</a></li>
</ul>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h2 class="h6 fw-bold mb-0">{{ __('shop.admin.add_attribute') }}</h2>
    </div>
    <div class="card-body">
        <form method="post" action="{{ route('admin.attributes.store') }}" class="row g-2 align-items-end">
            @csrf
            <div class="col-md-5">
                <label class="form-label">{{ __('shop.admin.attribute_name') }}</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-shop">{{ __('shop.admin.create_attribute_btn') }}</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light small text-uppercase text-secondary">
                <tr>
                    <th>{{ __('shop.admin.attribute_name') }}</th>
                    <th>{{ __('shop.admin.values') }}</th>
                    <th class="text-end">{{ __('shop.admin.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($attributes as $attribute)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $attribute->localName() }}</div>
                            <div class="small text-secondary">{{ $attribute->slug }}</div>
                        </td>
                        <td>
                            @if ($attribute->presetValues->isEmpty())
                                <span class="text-secondary small">{{ __('shop.admin.no_values') }}</span>
                            @else
                                @foreach ($attribute->presetValues as $value)
                                    <span class="badge bg-light text-dark border me-1 mb-1">
                                        <span class="color-value">{!! $renderValueLabel($attribute->slug, $value->value) !!}</span>
                                    </span>
                                @endforeach
                            @endif
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#edit-attr-{{ $attribute->id }}">
                                {{ __('shop.admin.edit') }}
                            </button>
                            <form method="post" action="{{ route('admin.attributes.destroy', $attribute) }}" class="d-inline" onsubmit="return confirm(@json(__('shop.admin.delete_confirm')));">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('shop.admin.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                    <tr class="collapse" id="edit-attr-{{ $attribute->id }}">
                        <td colspan="3" class="bg-light">
                            <form method="post" action="{{ route('admin.attributes.update', $attribute) }}" class="row g-2 mb-3">
                                @csrf
                                @method('PATCH')
                                <div class="col-md-4">
                                    <label class="form-label small">{{ __('shop.admin.attribute_name') }}</label>
                                    <input type="text" name="name" value="{{ $attribute->name }}" class="form-control form-control-sm" required>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-shop btn-sm">{{ __('shop.admin.save_changes') }}</button>
                                </div>
                            </form>

                            @php
                                $presetOptions = AttributePresetOptions::forSlug($attribute->slug);
                            @endphp

                            <form method="post" action="{{ route('admin.attribute-values.store', $attribute) }}" class="row g-2 align-items-end mb-3" novalidate>
                                @csrf
                                <div class="col-md-4">
                                    <label class="form-label small">{{ __('shop.admin.add_value') }}</label>
                                    @if ($presetOptions !== [] && AttributePresetOptions::isChipAttribute($attribute->slug))
                                        @php
                                            $selectedValues = collect(old('value', []))
                                                ->map(fn ($value) => (string) $value)
                                                ->all();
                                        @endphp
                                        <div class="color-selection-count js-color-selection-count">
                                            {{ __('shop.admin.selected_values_count', ['count' => count($selectedValues)]) }}
                                        </div>
                                        <div class="color-chip-list js-color-chip-list">
                                            @foreach ($presetOptions as $option)
                                                <div>
                                                    <input
                                                        type="checkbox"
                                                        name="value[]"
                                                        value="{{ $option }}"
                                                        class="color-chip-input js-color-chip-input"
                                                        id="attribute-{{ $attribute->id }}-new-color-{{ \Illuminate\Support\Str::slug($option) }}"
                                                        @checked(in_array($option, $selectedValues, true))
                                                    >
                                                    <label class="color-chip-label" for="attribute-{{ $attribute->id }}-new-color-{{ \Illuminate\Support\Str::slug($option) }}">
                                                        {!! $renderValueLabel($attribute->slug, $option) !!}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                        @error('value')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                        @error('value.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    @elseif ($presetOptions !== [])
                                        <select name="value" class="form-select form-select-sm @error('value') is-invalid @enderror" required>
                                            <option value="">{{ __('shop.admin.select_value') }}</option>
                                            @foreach ($presetOptions as $option)
                                                <option value="{{ $option }}">{{ $option }}</option>
                                            @endforeach
                                        </select>
                                    @else
                                        <input type="text" name="value" class="form-control form-control-sm @error('value') is-invalid @enderror" required>
                                    @endif
                                    @if (! ($presetOptions !== [] && AttributePresetOptions::isChipAttribute($attribute->slug)))
                                        @error('value')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    @endif
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-outline-primary btn-sm">{{ __('shop.admin.add_value_btn') }}</button>
                                </div>
                            </form>

                            @if ($attribute->presetValues->isNotEmpty())
                                <div class="table-responsive">
                                    <table class="table table-sm mb-0">
                                        <thead>
                                            <tr>
                                                <th>{{ __('shop.admin.value') }}</th>
                                                <th>{{ __('shop.admin.slug') }}</th>
                                                <th class="text-end">{{ __('shop.admin.actions') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($attribute->presetValues as $value)
                                                <tr>
                                                    <td>
                                                        <span class="color-value">{!! $renderValueLabel($attribute->slug, $value->value) !!}</span>
                                                    </td>
                                                    <td>{{ $value->slug }}</td>
                                                    <td class="text-end">
                                                        <form method="post" action="{{ route('admin.attribute-values.update', $value) }}" class="d-inline-flex gap-1" novalidate>
                                                            @csrf
                                                            @method('PATCH')
                                                            @if ($presetOptions !== [] && AttributePresetOptions::isChipAttribute($attribute->slug))
                                                                <div class="color-chip-list justify-content-end" style="max-width: 520px;">
                                                                    @foreach ($presetOptions as $option)
                                                                        <div>
                                                                            <input
                                                                                type="radio"
                                                                                name="value"
                                                                                value="{{ $option }}"
                                                                                class="color-chip-input"
                                                                                id="value-{{ $value->id }}-color-{{ \Illuminate\Support\Str::slug($option) }}"
                                                                                @checked($value->value === $option)
                                                                                required
                                                                            >
                                                                            <label class="color-chip-label" for="value-{{ $value->id }}-color-{{ \Illuminate\Support\Str::slug($option) }}">
                                                                                {!! $renderValueLabel($attribute->slug, $option) !!}
                                                                            </label>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            @elseif ($presetOptions !== [])
                                                                <select name="value" class="form-select form-select-sm" style="width: 180px;" required>
                                                                    <option value="">{{ __('shop.admin.select_value') }}</option>
                                                                    @foreach ($presetOptions as $option)
                                                                        <option value="{{ $option }}" @selected($value->value === $option)>{{ $option }}</option>
                                                                    @endforeach
                                                                </select>
                                                            @else
                                                                <input type="text" name="value" value="{{ $value->value }}" class="form-control form-control-sm" style="width: 180px;" required>
                                                            @endif
                                                            <button type="submit" class="btn btn-sm btn-outline-secondary">{{ __('shop.admin.save_changes') }}</button>
                                                        </form>
                                                        <form method="post" action="{{ route('admin.attribute-values.destroy', $value) }}" class="d-inline" onsubmit="return confirm(@json(__('shop.admin.delete_confirm')));">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('shop.admin.delete') }}</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-secondary py-4">{{ __('shop.admin.no_attributes') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-body">
        {{ $attributes->links() }}
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.js-color-chip-list').forEach((list) => {
            const inputs = Array.from(list.querySelectorAll('.js-color-chip-input'));
            const counter = list.parentElement.querySelector('.js-color-selection-count');

            if (! counter) {
                return;
            }

            const labelTemplate = @json(__('shop.admin.selected_values_count', ['count' => '__COUNT__']));

            const updateCounter = () => {
                const selectedCount = inputs.filter((input) => input.checked).length;
                counter.textContent = labelTemplate.replace('__COUNT__', selectedCount);
            };

            inputs.forEach((input) => {
                input.addEventListener('change', updateCounter);
            });

            updateCounter();
        });
    });
</script>
@endpush
