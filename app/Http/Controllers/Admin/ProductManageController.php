<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributePresetValue;
use App\Models\AttributeValue;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\ActivityLogService;
use App\Services\SecureUploadService;
use App\Support\AttributePresetOptions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductManageController extends Controller
{
    public function __construct(
        private readonly ActivityLogService $activityLog,
        private readonly SecureUploadService $secureUpload
    ) {
    }

    public function dashboard(): View
    {
        $this->authorize('viewAny', Product::class);

        $query = Product::query()->with([
            'category',
            'attributes',
            'attributeValues.attribute',
            'variants' => function ($q) {
                $q->with('attributeValues.attribute')->latest();
            },
        ]);

        if (request()->filled('q')) {
            $term = request()->string('q')->toString();
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', '%'.$term.'%')
                    ->orWhere('name_ar', 'like', '%'.$term.'%')
                    ->orWhere('slug', 'like', '%'.$term.'%');
            });
        }

        if (request()->filled('category_id')) {
            $query->where('category_id', (int) request('category_id'));
        }

        if (request()->filled('status')) {
            $status = request('status');
            if ($status === 'active') {
                $query->where('status', true);
            } elseif ($status === 'inactive') {
                $query->where('status', false);
            }
        }

        $products = $query->latest()->paginate(20)->withQueryString();

        $categories = Category::query()
            ->where('status', true)
            ->orderBy(app()->getLocale() === 'ar' ? 'name_ar' : 'name')
            ->get();

        $attributes = Attribute::query()
            ->with('presetValues')
            ->orderBy('name')
            ->get();

        return view('admin.dashboard', [
            'products' => $products,
            'categories' => $categories,
            'attributes' => $attributes,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Product::class);

        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'name_ar' => 'nullable|string|max:255',
            'description' => 'required|string|max:5000',
            'description_ar' => 'nullable|string|max:5000',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'quantity' => 'required|integer|min:0|max:99999',
            'image' => 'nullable|string|max:2048',
            'image_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,svg|max:8192',
            'color' => 'nullable|string|max:120',
            'color_ar' => 'nullable|string|max:120',
            'has_variants' => 'nullable|boolean',
            'attribute_ids' => 'nullable|array',
            'attribute_ids.*' => 'integer|exists:attributes,id',
            'preset_value_ids' => 'nullable|array',
            'preset_value_ids.*' => 'integer|exists:attribute_preset_values,id',
        ]);

        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['base_price'] = $data['price'];
        $data['featured'] = $request->boolean('featured');
        $data['status'] = $request->boolean('status', true);
        $data['has_variants'] = $request->boolean('has_variants');
        $data['image'] = $this->resolveImage($request, $data['image'] ?? null, 'products');

        $product = Product::query()->create($data);
        $attributeIds = $data['has_variants'] ? array_map('intval', $data['attribute_ids'] ?? []) : [];
        $product->attributes()->sync($attributeIds);
        $this->syncPresetValuesForProduct($product, $attributeIds, $data['preset_value_ids'] ?? []);
        $this->activityLog->logModelChange($request, 'product.created', $product, null, $product->fresh()->toArray());

        return redirect()->route('admin.dashboard')->with('success', __('shop.admin.created'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->authorize('update', $product);

        $before = $product->toArray();
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'name_ar' => 'nullable|string|max:255',
            'description' => 'required|string|max:5000',
            'description_ar' => 'nullable|string|max:5000',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'quantity' => 'required|integer|min:0|max:99999',
            'image' => 'nullable|string|max:2048',
            'image_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,svg|max:8192',
            'color' => 'nullable|string|max:120',
            'color_ar' => 'nullable|string|max:120',
            'has_variants' => 'nullable|boolean',
            'attribute_ids' => 'nullable|array',
            'attribute_ids.*' => 'integer|exists:attributes,id',
            'preset_value_ids' => 'nullable|array',
            'preset_value_ids.*' => 'integer|exists:attribute_preset_values,id',
        ]);

        $baseSlug = Str::slug($data['name']);
        $data['slug'] = $baseSlug !== $product->slug ? $this->uniqueSlug($data['name'], $product->id) : $product->slug;
        $data['base_price'] = $data['price'];
        $data['featured'] = $request->boolean('featured');
        $data['status'] = $request->boolean('status');
        $data['has_variants'] = $request->boolean('has_variants');
        $data['image'] = $this->resolveImage($request, $data['image'] ?? $product->image, 'products');
        $attributeIds = $data['has_variants'] ? array_map('intval', $data['attribute_ids'] ?? []) : [];
        $this->assertCanDisableVariants($product, $data['has_variants']);
        $this->assertRemovedAttributesAreUnused($product, $attributeIds);

        $product->update($data);
        $product->attributes()->sync($attributeIds);
        $this->syncPresetValuesForProduct($product, $attributeIds, $data['preset_value_ids'] ?? []);
        $this->activityLog->logModelChange($request, 'product.updated', $product, $before, $product->fresh()->toArray());

        return redirect()->route('admin.dashboard')->with('success', __('shop.admin.updated'));
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('delete', $product);

        $before = $product->toArray();
        $product->delete();
        $this->activityLog->logModelChange($request(), 'product.deleted', $product, $before, null);

        return redirect()->route('admin.dashboard')->with('success', __('shop.admin.deleted'));
    }

    public function storeVariant(Request $request, Product $product): RedirectResponse
    {
        $this->authorize('update', $product);

        $data = $request->validate([
            'sku' => 'required|string|max:120|unique:product_variants,sku',
            'sale_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0|max:999999',
            'image' => 'nullable|string|max:2048',
            'image_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,svg|max:8192',
            'is_active' => 'nullable|boolean',
            'attribute_value_ids' => 'nullable|array',
            'attribute_value_ids.*' => 'integer|exists:attribute_values,id',
        ]);

        $attributeValueIds = collect($data['attribute_value_ids'] ?? [])->map(fn ($id) => (int) $id)->unique()->values()->all();
        $this->assertValuesBelongToProductAttributes($product, $attributeValueIds);

        $this->assertUniqueAttributesPerVariant($attributeValueIds);
        $calculatedPrice = $this->calculateVariantPrice($product, $attributeValueIds);

        $signature = $this->variantSignature($attributeValueIds);
        if ($signature !== null) {
            $exists = ProductVariant::query()
                ->where('product_id', $product->id)
                ->where('variant_signature', $signature)
                ->exists();

            if ($exists) {
                return back()->withErrors(['attribute_value_ids' => __('shop.admin.variant_combo_exists')])->withInput();
            }
        }

        $variant = ProductVariant::query()->create([
            'product_id' => $product->id,
            'sku' => $data['sku'],
            'variant_signature' => $signature,
            'price' => $calculatedPrice,
            'sale_price' => $data['sale_price'] ?? null,
            'stock' => $data['stock'],
            'image' => $this->resolveImage($request, $data['image'] ?? null, 'products'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        $variant->attributeValues()->sync($attributeValueIds);
        $this->activityLog->logModelChange($request, 'inventory.variant_created', $variant, null, $variant->fresh()->toArray());

        return redirect()->route('admin.dashboard')->with('success', __('shop.admin.variant_created'));
    }

    public function updateVariant(Request $request, ProductVariant $variant): RedirectResponse
    {
        $this->authorize('update', $variant);

        $before = $variant->toArray();
        $data = $request->validate([
            'sku' => 'required|string|max:120|unique:product_variants,sku,'.$variant->id,
            'sale_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0|max:999999',
            'image' => 'nullable|string|max:2048',
            'image_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,svg|max:8192',
            'is_active' => 'nullable|boolean',
            'attribute_value_ids' => 'nullable|array',
            'attribute_value_ids.*' => 'integer|exists:attribute_values,id',
        ]);

        $attributeValueIds = collect($data['attribute_value_ids'] ?? [])->map(fn ($id) => (int) $id)->unique()->values()->all();
        $this->assertValuesBelongToProductAttributes($variant->product, $attributeValueIds);

        $this->assertUniqueAttributesPerVariant($attributeValueIds);
        $calculatedPrice = $this->calculateVariantPrice($variant->product, $attributeValueIds);

        $signature = $this->variantSignature($attributeValueIds);
        if ($signature !== null) {
            $exists = ProductVariant::query()
                ->where('product_id', $variant->product_id)
                ->where('variant_signature', $signature)
                ->where('id', '!=', $variant->id)
                ->exists();

            if ($exists) {
                return back()->withErrors(['attribute_value_ids' => __('shop.admin.variant_combo_exists')])->withInput();
            }
        }

        $variant->update([
            'sku' => $data['sku'],
            'variant_signature' => $signature,
            'price' => $calculatedPrice,
            'sale_price' => $data['sale_price'] ?? null,
            'stock' => $data['stock'],
            'image' => $this->resolveImage($request, $data['image'] ?? $variant->image, 'products'),
            'is_active' => $request->boolean('is_active'),
        ]);

        $variant->attributeValues()->sync($attributeValueIds);
        $this->activityLog->logModelChange($request, 'inventory.variant_updated', $variant, $before, $variant->fresh()->toArray());

        return redirect()->route('admin.dashboard')->with('success', __('shop.admin.variant_updated'));
    }

    public function destroyVariant(ProductVariant $variant): RedirectResponse
    {
        $this->authorize('delete', $variant);

        $before = $variant->toArray();
        $variant->delete();
        $this->activityLog->logModelChange(request(), 'inventory.variant_deleted', $variant, $before, null);

        return redirect()->route('admin.dashboard')->with('success', __('shop.admin.variant_deleted'));
    }

    public function storeAttributeValue(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'attribute_id' => 'required|integer|exists:attributes,id',
            'value' => 'required|string|max:120',
            'extra_price' => 'nullable|numeric|min:-999999|max:999999',
            'image' => 'nullable|string|max:2048',
            'image_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,svg|max:8192',
        ]);

        if (! $product->attributes()->where('attributes.id', $data['attribute_id'])->exists()) {
            return back()->withErrors([
                'attribute_id' => __('shop.admin.product_attribute_missing'),
            ])->withInput();
        }

        $exists = AttributeValue::query()
            ->where('product_id', $product->id)
            ->where('attribute_id', $data['attribute_id'])
            ->whereRaw('LOWER(value) = ?', [mb_strtolower($data['value'])])
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'value' => __('shop.admin.attribute_value_exists'),
            ])->withInput();
        }

        AttributeValue::query()->create([
            'product_id' => $product->id,
            'attribute_id' => $data['attribute_id'],
            'value' => $data['value'],
            'extra_price' => $data['extra_price'] ?? 0,
            'color_code' => $this->resolveColorCodeByAttributeId((int) $data['attribute_id'], $data['value']),
            'image' => $this->resolveImage($request, $data['image'] ?? null, 'products/attributes'),
        ]);

        return redirect()->route('admin.dashboard')->with('success', __('shop.admin.product_attribute_value_created'));
    }

    public function updateAttributeValue(Request $request, AttributeValue $value): RedirectResponse
    {
        $data = $request->validate([
            'value' => 'required|string|max:120',
            'extra_price' => 'nullable|numeric|min:-999999|max:999999',
            'image' => 'nullable|string|max:2048',
            'image_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,svg|max:8192',
        ]);

        $exists = AttributeValue::query()
            ->where('product_id', $value->product_id)
            ->where('attribute_id', $value->attribute_id)
            ->where('id', '!=', $value->id)
            ->whereRaw('LOWER(value) = ?', [mb_strtolower($data['value'])])
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'value' => __('shop.admin.attribute_value_exists'),
            ])->withInput();
        }

        $value->update([
            'value' => $data['value'],
            'slug' => null,
            'extra_price' => $data['extra_price'] ?? 0,
            'color_code' => $this->resolveColorCodeByAttributeId((int) $value->attribute_id, $data['value']),
            'image' => $this->resolveImage($request, $data['image'] ?? $value->image, 'products/attributes'),
        ]);

        $this->recalculateVariantPricesUsingValue($value);

        return redirect()->route('admin.dashboard')->with('success', __('shop.admin.product_attribute_value_updated'));
    }

    public function destroyAttributeValue(AttributeValue $value): RedirectResponse
    {
        if ($value->variants()->exists()) {
            return redirect()->route('admin.dashboard')->with('error', __('shop.admin.attribute_value_delete_blocked'));
        }

        $value->delete();

        return redirect()->route('admin.dashboard')->with('success', __('shop.admin.product_attribute_value_deleted'));
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $seed = $base !== '' ? $base : 'product';
        $slug = $seed;
        $counter = 2;

        while (Product::query()
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $seed.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    private function resolveImage(Request $request, ?string $fallback, string $directory): ?string
    {
        if ($request->hasFile('image_file')) {
            return $this->secureUpload->storePublicImage($request->file('image_file'), $directory);
        }

        return $fallback;
    }

    /**
     * @param  array<int>  $attributeValueIds
     */
    private function variantSignature(array $attributeValueIds): ?string
    {
        if ($attributeValueIds === []) {
            return null;
        }

        sort($attributeValueIds);

        return implode('-', $attributeValueIds);
    }

    /**
     * @param  array<int>  $attributeValueIds
     */
    private function assertUniqueAttributesPerVariant(array $attributeValueIds): void
    {
        if ($attributeValueIds === []) {
            return;
        }

        $attributeIds = AttributeValue::query()
            ->whereIn('id', $attributeValueIds)
            ->pluck('attribute_id')
            ->all();

        if (count($attributeIds) !== count(array_unique($attributeIds))) {
            throw ValidationException::withMessages([
                'attribute_value_ids' => __('shop.admin.variant_duplicate_attribute'),
            ]);
        }
    }

    /**
     * @param  array<int>  $attributeValueIds
     */
    private function calculateVariantPrice(Product $product, array $attributeValueIds): float
    {
        $basePrice = (float) ($product->base_price ?? $product->price);

        if ($attributeValueIds === []) {
            return round($basePrice, 2);
        }

        $extra = (float) AttributeValue::query()
            ->where('product_id', $product->id)
            ->whereIn('id', $attributeValueIds)
            ->sum('extra_price');

        return round($basePrice + $extra, 2);
    }

    /**
     * @param array<int> $attributeValueIds
     */
    private function assertValuesBelongToProductAttributes(Product $product, array $attributeValueIds): void
    {
        if ($attributeValueIds === []) {
            return;
        }

        $allowedAttributeIds = $product->attributes()->pluck('attributes.id')->all();
        if ($allowedAttributeIds === []) {
            throw ValidationException::withMessages([
                'attribute_value_ids' => __('shop.admin.product_attributes_required'),
            ]);
        }

        $invalidCount = AttributeValue::query()
            ->where('product_id', '!=', $product->id)
            ->whereIn('id', $attributeValueIds)
            ->count();

        if ($invalidCount > 0) {
            throw ValidationException::withMessages([
                'attribute_value_ids' => __('shop.admin.variant_values_outside_product_attributes'),
            ]);
        }

        $invalidCount = AttributeValue::query()
            ->whereIn('id', $attributeValueIds)
            ->whereNotIn('attribute_id', $allowedAttributeIds)
            ->count();

        if ($invalidCount > 0) {
            throw ValidationException::withMessages([
                'attribute_value_ids' => __('shop.admin.variant_values_outside_product_attributes'),
            ]);
        }
    }

    /**
     * @param  array<int>  $attributeIds
     */
    private function assertRemovedAttributesAreUnused(Product $product, array $attributeIds): void
    {
        $removedAttributeIds = $product->attributes()
            ->pluck('attributes.id')
            ->diff($attributeIds)
            ->values()
            ->all();

        if ($removedAttributeIds === []) {
            return;
        }

        $used = $product->variants()
            ->whereHas('attributeValues', fn ($query) => $query->whereIn('attribute_id', $removedAttributeIds))
            ->exists();

        if ($used) {
            throw ValidationException::withMessages([
                'attribute_ids' => __('shop.admin.attribute_remove_blocked_by_variants'),
            ]);
        }
    }

    private function assertCanDisableVariants(Product $product, bool $hasVariants): void
    {
        if ($hasVariants || ! $product->has_variants) {
            return;
        }

        if ($product->variants()->exists()) {
            throw ValidationException::withMessages([
                'has_variants' => __('shop.admin.has_variants_disable_blocked'),
            ]);
        }
    }

    private function recalculateVariantPricesUsingValue(AttributeValue $value): void
    {
        $variantIds = $value->variants()->pluck('product_variants.id');
        if ($variantIds->isEmpty()) {
            return;
        }

        $variants = ProductVariant::query()
            ->whereIn('id', $variantIds)
            ->with(['product', 'attributeValues'])
            ->get();

        foreach ($variants as $variant) {
            $variant->update([
                'price' => $this->calculateVariantPrice($variant->product, $variant->attributeValues->pluck('id')->map(fn ($id) => (int) $id)->all()),
            ]);
        }
    }

    /**
     * @param array<int> $attributeIds
     * @param array<int|string> $presetValueIds
     */
    private function syncPresetValuesForProduct(Product $product, array $attributeIds, array $presetValueIds): void
    {
        if ($attributeIds === []) {
            return;
        }

        $presetIds = collect($presetValueIds)->map(fn ($id) => (int) $id)->unique()->values()->all();
        if ($presetIds === []) {
            return;
        }

        $presets = AttributePresetValue::query()
            ->whereIn('id', $presetIds)
            ->whereIn('attribute_id', $attributeIds)
            ->get();

        foreach ($presets as $preset) {
            AttributeValue::query()->firstOrCreate(
                [
                    'product_id' => $product->id,
                    'attribute_id' => $preset->attribute_id,
                    'slug' => $preset->slug,
                ],
                [
                    'value' => $preset->value,
                    'extra_price' => 0,
                    'color_code' => $preset->color_code ?: $this->resolveColorCodeByAttributeId((int) $preset->attribute_id, $preset->value),
                ]
            );
        }
    }

    private function resolveColorCodeByAttributeId(int $attributeId, string $value): ?string
    {
        $attributeSlug = Attribute::query()->whereKey($attributeId)->value('slug');

        if (! is_string($attributeSlug) || ! AttributePresetOptions::isColorAttribute($attributeSlug)) {
            return null;
        }

        return AttributePresetOptions::colorCode($value);
    }
}

