<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductVariant>
 */
class ProductVariantFactory extends Factory
{
    public function definition(): array
    {
        $price = fake()->randomFloat(2, 10, 250);

        return [
            'product_id' => Product::factory()->state(['has_variants' => true, 'quantity' => 0]),
            'sku' => strtoupper(fake()->unique()->bothify('SKU-####-??')),
            'variant_signature' => fake()->unique()->uuid(),
            'price' => $price,
            'sale_price' => null,
            'stock' => fake()->numberBetween(1, 20),
            'image' => null,
            'is_active' => true,
        ];
    }
}
