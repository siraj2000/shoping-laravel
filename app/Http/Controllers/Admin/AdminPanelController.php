<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Attribute;
use App\Models\AttributePresetValue;
use App\Models\AttributeValue;
use App\Support\AttributePresetOptions;
use App\Models\Category;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\StoreSetting;
use App\Models\User;
use App\Services\ActivityLogService;
use App\Services\SecureUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminPanelController extends Controller
{
    public function __construct(
        private readonly ActivityLogService $activityLog,
        private readonly SecureUploadService $secureUpload
    ) {
    }

    public function attributes(): View
    {
        $this->authorize('viewAny', Attribute::class);

        $attributes = Attribute::query()
            ->withCount('presetValues')
            ->with('presetValues')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.attributes', [
            'attributes' => $attributes,
        ]);
    }

    public function storeAttribute(Request $request): RedirectResponse
    {
        $this->authorize('create', Attribute::class);

        $data = $request->validate([
            'name' => 'required|string|max:120|unique:attributes,name',
        ]);

        $attribute = Attribute::query()->create($data);
        $this->activityLog->logModelChange($request, 'attribute.created', $attribute, null, $attribute->toArray());

        return redirect()->route('admin.attributes')->with('success', __('shop.admin.attribute_created'));
    }

    public function updateAttribute(Request $request, Attribute $attribute): RedirectResponse
    {
        $this->authorize('update', $attribute);

        $before = $attribute->toArray();
        $data = $request->validate([
            'name' => 'required|string|max:120|unique:attributes,name,'.$attribute->id,
        ]);

        $attribute->update($data);
        $this->activityLog->logModelChange($request, 'attribute.updated', $attribute, $before, $attribute->fresh()->toArray());

        return redirect()->route('admin.attributes')->with('success', __('shop.admin.attribute_updated'));
    }

    public function destroyAttribute(Attribute $attribute): RedirectResponse
    {
        $this->authorize('delete', $attribute);

        if ($attribute->presetValues()->exists()) {
            return redirect()->route('admin.attributes')->with('error', __('shop.admin.attribute_delete_blocked'));
        }

        $before = $attribute->toArray();
        $attribute->delete();
        $this->activityLog->logModelChange(request(), 'attribute.deleted', $attribute, $before, null);

        return redirect()->route('admin.attributes')->with('success', __('shop.admin.attribute_deleted'));
    }

    public function storeAttributeValue(Request $request, Attribute $attribute): RedirectResponse
    {
        if (AttributePresetOptions::isChipAttribute($attribute->slug)) {
            $data = $request->validate([
                'value' => 'required|array|min:1',
                'value.*' => 'required|string|max:120',
            ]);

            $values = collect($data['value'])
                ->map(fn ($value) => trim((string) $value))
                ->filter()
                ->unique(fn ($value) => mb_strtolower($value))
                ->values();

            foreach ($values as $selectedValue) {
                $exists = AttributePresetValue::query()
                    ->where('attribute_id', $attribute->id)
                    ->whereRaw('LOWER(value) = ?', [mb_strtolower($selectedValue)])
                    ->exists();

                if ($exists) {
                    continue;
                }

                $attribute->presetValues()->create([
                    'value' => $selectedValue,
                    'color_code' => $this->resolveColorCode($attribute->slug, $selectedValue),
                ]);
            }
        } else {
            $data = $request->validate([
                'value' => 'required|string|max:120',
            ]);

            $exists = AttributePresetValue::query()
                ->where('attribute_id', $attribute->id)
                ->whereRaw('LOWER(value) = ?', [mb_strtolower($data['value'])])
                ->exists();

            if ($exists) {
                return redirect()->route('admin.attributes')->withErrors([
                    'value' => __('shop.admin.attribute_value_exists'),
                ])->withInput();
            }

            $attribute->presetValues()->create([
                'value' => $data['value'],
                'color_code' => $this->resolveColorCode($attribute->slug, $data['value']),
            ]);
        }

        return redirect()->route('admin.attributes')->with('success', __('shop.admin.attribute_value_created'));
    }

    public function updateAttributeValue(Request $request, AttributePresetValue $attributeValue): RedirectResponse
    {
        $data = $request->validate([
            'value' => 'required|string|max:120',
        ]);

        $exists = AttributePresetValue::query()
            ->where('attribute_id', $attributeValue->attribute_id)
            ->where('id', '!=', $attributeValue->id)
            ->whereRaw('LOWER(value) = ?', [mb_strtolower($data['value'])])
            ->exists();

        if ($exists) {
            return redirect()->route('admin.attributes')->withErrors([
                'value' => __('shop.admin.attribute_value_exists'),
            ])->withInput();
        }

        $attributeValue->update([
            'value' => $data['value'],
            'slug' => null,
            'color_code' => $this->resolveColorCode($attributeValue->attribute->slug, $data['value']),
        ]);

        return redirect()->route('admin.attributes')->with('success', __('shop.admin.attribute_value_updated'));
    }

    public function destroyAttributeValue(AttributePresetValue $attributeValue): RedirectResponse
    {
        $attributeValue->delete();

        return redirect()->route('admin.attributes')->with('success', __('shop.admin.attribute_value_deleted'));
    }

    public function categories(): View
    {
        $this->authorize('viewAny', Category::class);

        $categories = Category::query()
            ->withCount('products')
            ->orderBy(app()->getLocale() === 'ar' ? 'name_ar' : 'name')
            ->paginate(20);

        return view('admin.categories', [
            'categories' => $categories,
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $this->authorize('create', Category::class);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'name_ar' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:5000',
            'description_ar' => 'nullable|string|max:5000',
            'image' => 'nullable|string|max:2048',
            'image_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,svg|max:8192',
            'status' => 'nullable|boolean',
        ]);

        $data['slug'] = $this->uniqueCategorySlug($data['name']);
        $data['status'] = $request->boolean('status', true);
        $data['image'] = $this->resolveImage($request, $data['image'] ?? null, 'categories');

        $category = Category::query()->create($data);
        $this->activityLog->logModelChange($request, 'category.created', $category, null, $category->toArray());

        return redirect()->route('admin.categories')->with('success', __('shop.admin.category_created'));
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $this->authorize('update', $category);

        $before = $category->toArray();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'name_ar' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:5000',
            'description_ar' => 'nullable|string|max:5000',
            'image' => 'nullable|string|max:2048',
            'image_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,svg|max:8192',
            'status' => 'nullable|boolean',
        ]);

        $baseSlug = Str::slug($data['name']);
        $data['slug'] = $baseSlug !== $category->slug ? $this->uniqueCategorySlug($data['name'], $category->id) : $category->slug;
        $data['status'] = $request->boolean('status');
        $data['image'] = $this->resolveImage($request, $data['image'] ?? $category->image, 'categories');

        $category->update($data);
        $this->activityLog->logModelChange($request, 'category.updated', $category, $before, $category->fresh()->toArray());

        return redirect()->route('admin.categories')->with('success', __('shop.admin.category_updated'));
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        $this->authorize('delete', $category);

        if ($category->products()->exists()) {
            return redirect()->route('admin.categories')->with('error', __('shop.admin.category_delete_blocked'));
        }

        $before = $category->toArray();
        $category->delete();
        $this->activityLog->logModelChange(request(), 'category.deleted', $category, $before, null);

        return redirect()->route('admin.categories')->with('success', __('shop.admin.category_deleted'));
    }

    public function orders(): View
    {
        $this->authorize('viewAny', Order::class);

        $orders = $this->filteredOrdersQuery(request())
            ->latest()
            ->paginate(20);

        return view('admin.orders', [
            'orders' => $orders,
        ]);
    }

    public function exportOrders(Request $request): StreamedResponse
    {
        $this->authorize('export', Order::class);

        $orders = $this->filteredOrdersQuery($request)
            ->latest()
            ->get();

        $filename = 'orders-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Order ID',
                'Customer',
                'Email',
                'Phone',
                'Status',
                'Payment Method',
                'Payment Status',
                'Items',
                'Subtotal',
                'Discount',
                'Shipping',
                'Tax',
                'Total',
                'Created At',
            ]);

            foreach ($orders as $order) {
                fputcsv($handle, [
                    $order->id,
                    $order->full_name,
                    $order->email,
                    $order->phone,
                    $order->status,
                    $order->payment_method,
                    $order->payment_status,
                    $order->orderItems->sum('quantity'),
                    number_format((float) $order->subtotal, 2, '.', ''),
                    number_format((float) $order->discount_amount, 2, '.', ''),
                    number_format((float) $order->shipping_amount, 2, '.', ''),
                    number_format((float) $order->tax_amount, 2, '.', ''),
                    number_format((float) $order->total_price, 2, '.', ''),
                    optional($order->created_at)->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function invoice(Order $order): View
    {
        $this->authorize('view', $order);

        $order->loadMissing(['user', 'orderItems.product', 'orderItems.variant.attributeValues.attribute']);

        return view('admin.orders-invoice', [
            'order' => $order,
            'storeName' => StoreSetting::getValue('store_name', __('shop.brand')),
            'storeEmail' => StoreSetting::getValue('store_email'),
            'storePhone' => StoreSetting::getValue('store_phone'),
            'storeAddress' => StoreSetting::getValue('store_address'),
        ]);
    }

    public function invoicePdf(Order $order): Response
    {
        $this->authorize('view', $order);

        $order->loadMissing(['user', 'orderItems.product', 'orderItems.variant.attributeValues.attribute']);

        $pdf = Pdf::loadView('admin.orders-invoice-pdf', [
            'order' => $order,
            'storeName' => StoreSetting::getValue('store_name', __('shop.brand')),
            'storeEmail' => StoreSetting::getValue('store_email'),
            'storePhone' => StoreSetting::getValue('store_phone'),
            'storeAddress' => StoreSetting::getValue('store_address'),
        ])
            ->setPaper('a4')
            ->setOption([
                'defaultFont' => 'DejaVu Sans',
            ]);

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="invoice-'.$order->id.'.pdf"',
        ]);
    }

    public function updateOrderStatus(Request $request, Order $order): RedirectResponse
    {
        $this->authorize('changeStatus', $order);

        $before = $order->only(['status', 'payment_status']);
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        $order->update([
            'status' => $validated['status'],
        ]);
        $this->activityLog->logModelChange($request, 'order.status_changed', $order, $before, $order->fresh()->only(['status', 'payment_status']));

        return redirect()->route('admin.orders')->with('success', __('shop.admin.order_updated'));
    }

    public function users(): View
    {
        $this->authorize('viewAny', User::class);

        $users = User::query()
            ->where('role', '!=', 'super_admin')
            ->withCount(['orders', 'carts'])
            ->latest()
            ->paginate(20);

        return view('admin.users', [
            'users' => $users,
        ]);
    }

    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        $this->authorize('manageAdmins', User::class);

        if ($user->isSuperAdmin()) {
            return redirect()->route('admin.users')->with('error', __('shop.flash.super_admin_denied'));
        }

        $before = $user->only(['role', 'is_active', 'blocked_at', 'block_reason']);
        $validated = $request->validate([
            'role' => 'required|in:user,admin',
            'is_active' => 'nullable|boolean',
            'block_reason' => 'nullable|string|max:255',
        ]);

        $user->update([
            'role' => $validated['role'],
            'is_active' => $request->boolean('is_active', true),
            'blocked_at' => $request->boolean('is_active', true) ? null : now(),
            'block_reason' => $request->boolean('is_active', true) ? null : ($validated['block_reason'] ?? null),
        ]);
        $this->activityLog->logModelChange($request, 'user.access_updated', $user, $before, $user->fresh()->only(['role', 'is_active', 'blocked_at', 'block_reason']));

        return redirect()->route('admin.users')->with('success', __('shop.admin.user_role_updated'));
    }

    private function uniqueCategorySlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $seed = $base !== '' ? $base : 'category';
        $slug = $seed;
        $counter = 2;

        while (Category::query()
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $seed.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    private function filteredOrdersQuery(Request $request)
    {
        return Order::query()
            ->with(['user', 'orderItems.product', 'orderItems.variant.attributeValues.attribute'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->string('q')->toString();

                $query->where(function ($inner) use ($term) {
                    $inner->where('full_name', 'like', '%'.$term.'%')
                        ->orWhere('email', 'like', '%'.$term.'%')
                        ->orWhere('phone', 'like', '%'.$term.'%')
                        ->orWhere('id', $term);
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->string('status')->toString());
            })
            ->when($request->filled('date_from'), function ($query) use ($request) {
                $query->whereDate('created_at', '>=', $request->string('date_from')->toString());
            })
            ->when($request->filled('date_to'), function ($query) use ($request) {
                $query->whereDate('created_at', '<=', $request->string('date_to')->toString());
            });
    }

    private function resolveColorCode(string $attributeSlug, string $value): ?string
    {
        if (! AttributePresetOptions::isColorAttribute($attributeSlug)) {
            return null;
        }

        return AttributePresetOptions::colorCode($value);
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
            $basePrice = (float) ($variant->product->base_price ?? $variant->product->price);
            $extra = (float) $variant->attributeValues->sum(fn (AttributeValue $v) => (float) $v->extra_price);
            $variant->update([
                'price' => round($basePrice + $extra, 2),
            ]);
        }
    }

    private function resolveImage(Request $request, ?string $fallback, string $directory): ?string
    {
        if ($request->hasFile('image_file')) {
            return $this->secureUpload->storePublicImage($request->file('image_file'), $directory);
        }

        return $fallback;
    }
}

