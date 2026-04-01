<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = Str::title(fake()->unique()->words(3, true));
        $price = fake()->randomFloat(2, 10, 250);

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'name_ar' => 'منتج '.fake()->unique()->numberBetween(1, 9999),
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1, 9999),
            'description' => fake()->paragraph(),
            'description_ar' => 'وصف عربي تجريبي',
            'base_price' => $price,
            'price' => $price,
            'old_price' => null,
            'quantity' => fake()->numberBetween(1, 25),
            'image' => null,
            'color' => 'black',
            'color_ar' => 'أسود',
            'status' => true,
            'featured' => false,
            'has_variants' => false,
        ];
    }
}
