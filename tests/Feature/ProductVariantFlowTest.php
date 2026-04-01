<?php

namespace Tests\Feature;

use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductVariantFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_variants_endpoint_returns_variant_payload(): void
    {
        $product = Product::factory()->create([
            'slug' => 'variant-product',
            'has_variants' => true,
            'quantity' => 0,
        ]);
        $attribute = Attribute::query()->create([
            'name' => 'Color',
            'slug' => 'color',
        ]);
        $value = AttributeValue::query()->create([
            'product_id' => $product->id,
            'attribute_id' => $attribute->id,
            'value' => 'White',
            'slug' => 'white',
            'extra_price' => 0,
        ]);
        $variant = ProductVariant::factory()->create([
            'product_id' => $product->id,
            'price' => 25,
            'sale_price' => 20,
        ]);
        $variant->attributeValues()->attach($value->id);

        $this->getJson(route('products.variants', $product->slug))
            ->assertOk()
            ->assertJsonPath('product_name', $product->name)
            ->assertJsonPath('variants.0.id', $variant->id)
            ->assertJsonPath('variants.0.attributes.0.attribute', 'Color')
            ->assertJsonPath('variants.0.attributes.0.value', 'White');
    }

    public function test_cart_rejects_variant_that_does_not_belong_to_product(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'has_variants' => true,
            'quantity' => 0,
        ]);
        $otherVariant = ProductVariant::factory()->create();

        $this->actingAs($user)->post(route('cart.add'), [
            'product_id' => $product->id,
            'product_variant_id' => $otherVariant->id,
            'quantity' => 1,
        ])->assertNotFound();
    }
}
