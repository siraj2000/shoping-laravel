<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\AttributeValue;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        return $this->renderListing($request, false);
    }

    public function recentlyAdded(Request $request): View
    {
        return $this->renderListing($request, true);
    }

    private function renderListing(Request $request, bool $recentlyAddedOnly): View
    {
        $query = Product::query()
            ->where('status', true)
            ->with('category');

        if ($request->filled('q')) {
            $term = $request->string('q')->toString();
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', '%'.$term.'%')
                    ->orWhere('name_ar', 'like', '%'.$term.'%');
            });
        }

        $categorySlugs = array_filter((array) $request->input('categories', []));
        if ($categorySlugs !== []) {
            $query->whereHas('category', function ($q) use ($categorySlugs) {
                $q->whereIn('slug', $categorySlugs)->where('status', true);
            });
        } elseif ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->string('category'))
                    ->where('status', true);
            });
        }

        if ($request->boolean('in_stock')) {
            $query->where('quantity', '>', 0);
        }

        if ($request->filled('price_min')) {
            $query->where('price', '>=', (float) $request->input('price_min'));
        }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', (float) $request->input('price_max'));
        }

        $colors = array_filter((array) $request->input('colors', []));
        if ($colors !== []) {
            $query->whereIn('color', $colors);
        }

        if ($recentlyAddedOnly || $request->boolean('recently_added')) {
            $query->where('created_at', '>=', now()->subDays(30));
        }

        $nameColumn = app()->getLocale() === 'ar' ? 'name_ar' : 'name';

        match ($request->input('sort', 'newest')) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name' => $query->orderBy($nameColumn),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::query()
            ->where('status', true)
            ->orderBy(app()->getLocale() === 'ar' ? 'name_ar' : 'name')
            ->get();

        $colorOptions = Product::query()
            ->where('status', true)
            ->whereNotNull('color')
            ->where('color', '!=', '')
            ->distinct()
            ->orderBy('color')
            ->pluck('color');

        return view('products.index', [
            'products' => $products,
            'categories' => $categories,
            'colorOptions' => $colorOptions,
            'activeCategorySlug' => $request->string('category')->toString(),
            'selectedCategories' => $categorySlugs,
            'recentlyAddedOnly' => $recentlyAddedOnly,
        ]);
    }

    public function show(string $slug): View
    {
        $product = Product::query()
            ->where('slug', $slug)
            ->where('status', true)
            ->with(['category', 'attributeValues.attribute', 'variants' => function ($q) {
                $q->where('is_active', true)
                    ->with('attributeValues.attribute')
                    ->orderBy('price');
            }])
            ->firstOrFail();

        $related = Product::query()
            ->where('status', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->with('category')
            ->get();

        $colorValues = $product->attributeValues
            ->filter(fn (AttributeValue $value) => $value->attribute && $value->attribute->slug === 'color')
            ->sortBy('value')
            ->values();

        $availableColors = $colorValues->pluck('value')->values();

        $hasPurchasableStock = $product->variants->isNotEmpty()
            ? $product->variants->sum('stock') > 0
            : $product->quantity > 0;

        return view('products.show', [
            'product' => $product,
            'related' => $related,
            'availableColors' => $availableColors,
            'colorValues' => $colorValues,
            'variants' => $product->variants,
            'hasPurchasableStock' => $hasPurchasableStock,
        ]);
    }
}
