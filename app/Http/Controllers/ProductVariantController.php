<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;

class ProductVariantController extends Controller
{
    public function showBySlug(string $slug): JsonResponse
    {
        $product = Product::query()
            ->where('slug', $slug)
            ->with([
                'variants' => fn ($q) => $q->where('is_active', true)->orderBy('price'),
                'variants.attributeValues.attribute',
            ])
            ->firstOrFail();

        $payload = [
            'product_name' => $product->name,
            'variants' => $product->variants->map(function ($variant) {
                return [
                    'id' => $variant->id,
                    'sku' => $variant->sku,
                    'price' => (float) $variant->price,
                    'sale_price' => $variant->sale_price !== null ? (float) $variant->sale_price : null,
                    'final_price' => $variant->finalPrice(),
                    'stock' => (int) $variant->stock,
                    'is_active' => (bool) $variant->is_active,
                    'image' => $variant->image,
                    'attributes' => $variant->attributeValues->map(function ($value) {
                        return [
                            'attribute' => $value->attribute->name,
                            'value' => $value->value,
                        ];
                    })->values(),
                ];
            })->values(),
        ];

        return response()->json($payload);
    }
}
