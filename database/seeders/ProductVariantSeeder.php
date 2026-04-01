<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class ProductVariantSeeder extends Seeder
{
    public function run(): void
    {
        $product = Product::query()->updateOrCreate(
            ['slug' => 'iphone-15'],
            [
                'category_id' => $this->categoryId('tech'),
                'name' => 'iPhone 15',
                'name_ar' => 'آيفون 15',
                'description' => 'Apple iPhone 15 variants by color and storage.',
                'description_ar' => 'آيفون 15 مع متغيرات حسب اللون والسعة.',
                'base_price' => 999.00,
                'price' => 999.00,
                'quantity' => 0,
                'image' => 'https://images.unsplash.com/photo-1695048133142-1a20484d2569?auto=format&w=800&q=80',
                'status' => true,
                'featured' => true,
                'has_variants' => true,
                'color' => 'Black',
                'color_ar' => 'أسود',
            ]
        );

        $color = $this->attribute('color', 'Color');
        $storage = $this->attribute('storage', 'Storage');

        $product->attributes()->syncWithoutDetaching([$color->id, $storage->id]);

        $black = $this->attributeValue($product->id, $color->id, 'black', 'Black', [
            'color_code' => '#111111',
            'image' => 'https://images.unsplash.com/photo-1592286927505-1def25115558?auto=format&w=800&q=80',
        ]);
        $blue = $this->attributeValue($product->id, $color->id, 'blue', 'Blue', [
            'color_code' => '#2563eb',
            'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&w=800&q=80',
        ]);
        $pink = $this->attributeValue($product->id, $color->id, 'pink', 'Pink', [
            'color_code' => '#ec4899',
            'image' => 'https://images.unsplash.com/photo-1580910051074-3eb694886505?auto=format&w=800&q=80',
        ]);
        $s128 = $this->attributeValue($product->id, $storage->id, '128gb', '128GB');
        $s256 = $this->attributeValue($product->id, $storage->id, '256gb', '256GB');

        $this->upsertVariant($product->id, 'IP15-BLK-128', 999.00, 949.00, 12, 'https://images.unsplash.com/photo-1592286927505-1def25115558?auto=format&w=800&q=80', [$black->id, $s128->id]);
        $this->upsertVariant($product->id, 'IP15-BLK-256', 1099.00, null, 8, 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?auto=format&w=800&q=80', [$black->id, $s256->id]);
        $this->upsertVariant($product->id, 'IP15-BLU-128', 1019.00, 979.00, 10, 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&w=800&q=80', [$blue->id, $s128->id]);
        $this->upsertVariant($product->id, 'IP15-BLU-256', 1119.00, 1069.00, 6, 'https://images.unsplash.com/photo-1580910051074-3eb694886505?auto=format&w=800&q=80', [$blue->id, $s256->id]);
        $this->upsertVariant($product->id, 'IP15-PNK-128', 1029.00, 989.00, 9, 'https://images.unsplash.com/photo-1580910051074-3eb694886505?auto=format&w=800&q=80', [$pink->id, $s128->id]);
        $this->upsertVariant($product->id, 'IP15-PNK-256', 1129.00, 1089.00, 5, 'https://images.unsplash.com/photo-1580910051074-3eb694886505?auto=format&w=800&q=80', [$pink->id, $s256->id]);

        $this->seedGalaxyS24();
        $this->seedUrbanRunnerSneakers();
        $this->seedPremiumHoodie();
    }

    private function seedGalaxyS24(): void
    {
        $product = Product::query()->updateOrCreate(
            ['slug' => 'galaxy-s24'],
            [
                'category_id' => $this->categoryId('tech'),
                'name' => 'Galaxy S24',
                'name_ar' => 'جالاكسي S24',
                'description' => 'Samsung Galaxy S24 demo product with three colors for image switching tests.',
                'description_ar' => 'منتج تجريبي جالاكسي S24 بثلاثة ألوان لاختبار تبديل الصور.',
                'base_price' => 899.00,
                'price' => 899.00,
                'quantity' => 0,
                'image' => 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?auto=format&w=800&q=80',
                'status' => true,
                'featured' => true,
                'has_variants' => true,
                'color' => 'Silver',
                'color_ar' => 'فضي',
            ]
        );

        $color = $this->attribute('color', 'Color');
        $storage = $this->attribute('storage', 'Storage');
        $product->attributes()->syncWithoutDetaching([$color->id, $storage->id]);

        $silver = $this->attributeValue($product->id, $color->id, 'silver', 'Silver', [
            'color_code' => '#c0c0c0',
            'image' => 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?auto=format&w=800&q=80',
        ]);
        $green = $this->attributeValue($product->id, $color->id, 'green', 'Green', [
            'color_code' => '#16a34a',
            'image' => 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?auto=format&w=800&q=80',
        ]);
        $purple = $this->attributeValue($product->id, $color->id, 'purple', 'Purple', [
            'color_code' => '#9333ea',
            'image' => 'https://images.unsplash.com/photo-1565849904461-04a58ad377e0?auto=format&w=800&q=80',
        ]);
        $s256 = $this->attributeValue($product->id, $storage->id, '256gb', '256GB');
        $s512 = $this->attributeValue($product->id, $storage->id, '512gb', '512GB');

        $this->upsertVariant($product->id, 'GS24-SLV-256', 899.00, 859.00, 11, 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?auto=format&w=800&q=80', [$silver->id, $s256->id]);
        $this->upsertVariant($product->id, 'GS24-SLV-512', 999.00, null, 6, 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?auto=format&w=800&q=80', [$silver->id, $s512->id]);
        $this->upsertVariant($product->id, 'GS24-GRN-256', 919.00, 879.00, 10, 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?auto=format&w=800&q=80', [$green->id, $s256->id]);
        $this->upsertVariant($product->id, 'GS24-GRN-512', 1019.00, 979.00, 5, 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?auto=format&w=800&q=80', [$green->id, $s512->id]);
        $this->upsertVariant($product->id, 'GS24-PRP-256', 929.00, 889.00, 9, 'https://images.unsplash.com/photo-1565849904461-04a58ad377e0?auto=format&w=800&q=80', [$purple->id, $s256->id]);
        $this->upsertVariant($product->id, 'GS24-PRP-512', 1029.00, 989.00, 4, 'https://images.unsplash.com/photo-1565849904461-04a58ad377e0?auto=format&w=800&q=80', [$purple->id, $s512->id]);
    }

    private function seedUrbanRunnerSneakers(): void
    {
        $product = Product::query()->updateOrCreate(
            ['slug' => 'urban-runner-sneakers'],
            [
                'category_id' => $this->categoryId('fashion'),
                'name' => 'Urban Runner Sneakers',
                'name_ar' => 'حذاء أوربان رانر',
                'description' => 'Demo sneakers with three colors and size variants for storefront testing.',
                'description_ar' => 'حذاء تجريبي بثلاثة ألوان ومقاسات لاختبار المتجر.',
                'base_price' => 119.00,
                'price' => 119.00,
                'quantity' => 0,
                'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&w=800&q=80',
                'status' => true,
                'featured' => true,
                'has_variants' => true,
                'color' => 'White',
                'color_ar' => 'أبيض',
            ]
        );

        $color = $this->attribute('color', 'Color');
        $size = $this->attribute('size', 'Size');
        $product->attributes()->syncWithoutDetaching([$color->id, $size->id]);

        $white = $this->attributeValue($product->id, $color->id, 'white', 'White', [
            'color_code' => '#ffffff',
            'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&w=800&q=80',
        ]);
        $black = $this->attributeValue($product->id, $color->id, 'black', 'Black', [
            'color_code' => '#111111',
            'image' => 'https://images.unsplash.com/photo-1543508282-6319a3e2621f?auto=format&w=800&q=80',
        ]);
        $red = $this->attributeValue($product->id, $color->id, 'red', 'Red', [
            'color_code' => '#dc2626',
            'image' => 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&w=800&q=80',
        ]);
        $medium = $this->attributeValue($product->id, $size->id, 'medium', 'Medium');
        $large = $this->attributeValue($product->id, $size->id, 'large', 'Large');

        $this->upsertVariant($product->id, 'URS-WHT-M', 119.00, 109.00, 14, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&w=800&q=80', [$white->id, $medium->id]);
        $this->upsertVariant($product->id, 'URS-WHT-L', 119.00, null, 8, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&w=800&q=80', [$white->id, $large->id]);
        $this->upsertVariant($product->id, 'URS-BLK-M', 121.00, 111.00, 12, 'https://images.unsplash.com/photo-1543508282-6319a3e2621f?auto=format&w=800&q=80', [$black->id, $medium->id]);
        $this->upsertVariant($product->id, 'URS-BLK-L', 121.00, null, 7, 'https://images.unsplash.com/photo-1543508282-6319a3e2621f?auto=format&w=800&q=80', [$black->id, $large->id]);
        $this->upsertVariant($product->id, 'URS-RED-M', 123.00, 113.00, 10, 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&w=800&q=80', [$red->id, $medium->id]);
        $this->upsertVariant($product->id, 'URS-RED-L', 123.00, null, 6, 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&w=800&q=80', [$red->id, $large->id]);
    }

    private function seedPremiumHoodie(): void
    {
        $product = Product::query()->updateOrCreate(
            ['slug' => 'premium-essential-hoodie'],
            [
                'category_id' => $this->categoryId('fashion'),
                'name' => 'Premium Essential Hoodie',
                'name_ar' => 'هودي أساسي فاخر',
                'description' => 'Demo hoodie with three colors so you can test color image switching on apparel too.',
                'description_ar' => 'هودي تجريبي بثلاثة ألوان لاختبار تبديل صور الألوان في الملابس أيضاً.',
                'base_price' => 79.00,
                'price' => 79.00,
                'quantity' => 0,
                'image' => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&w=800&q=80',
                'status' => true,
                'featured' => false,
                'has_variants' => true,
                'color' => 'Gray',
                'color_ar' => 'رمادي',
            ]
        );

        $color = $this->attribute('color', 'Color');
        $size = $this->attribute('size', 'Size');
        $product->attributes()->syncWithoutDetaching([$color->id, $size->id]);

        $gray = $this->attributeValue($product->id, $color->id, 'gray', 'Gray', [
            'color_code' => '#808080',
            'image' => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&w=800&q=80',
        ]);
        $olive = $this->attributeValue($product->id, $color->id, 'olive', 'Olive', [
            'color_code' => '#708238',
            'image' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&w=800&q=80',
        ]);
        $navy = $this->attributeValue($product->id, $color->id, 'navy', 'Navy', [
            'color_code' => '#1e3a8a',
            'image' => 'https://images.unsplash.com/photo-1503341504253-dff4815485f1?auto=format&w=800&q=80',
        ]);
        $medium = $this->attributeValue($product->id, $size->id, 'medium', 'Medium');
        $large = $this->attributeValue($product->id, $size->id, 'large', 'Large');

        $this->upsertVariant($product->id, 'PEH-GRY-M', 79.00, 69.00, 16, 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&w=800&q=80', [$gray->id, $medium->id]);
        $this->upsertVariant($product->id, 'PEH-GRY-L', 79.00, null, 10, 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&w=800&q=80', [$gray->id, $large->id]);
        $this->upsertVariant($product->id, 'PEH-OLV-M', 81.00, 71.00, 13, 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&w=800&q=80', [$olive->id, $medium->id]);
        $this->upsertVariant($product->id, 'PEH-OLV-L', 81.00, null, 9, 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&w=800&q=80', [$olive->id, $large->id]);
        $this->upsertVariant($product->id, 'PEH-NVY-M', 83.00, 73.00, 12, 'https://images.unsplash.com/photo-1503341504253-dff4815485f1?auto=format&w=800&q=80', [$navy->id, $medium->id]);
        $this->upsertVariant($product->id, 'PEH-NVY-L', 83.00, null, 8, 'https://images.unsplash.com/photo-1503341504253-dff4815485f1?auto=format&w=800&q=80', [$navy->id, $large->id]);
    }

    private function categoryId(string $slug): int
    {
        $category = Category::query()->firstOrCreate(
            ['slug' => $slug],
            [
                'name' => ucfirst(str_replace('-', ' ', $slug)),
                'description' => ucfirst(str_replace('-', ' ', $slug)).' products',
                'status' => true,
            ]
        );

        return (int) $category->id;
    }

    private function attribute(string $slug, string $name): Attribute
    {
        return Attribute::query()->firstOrCreate(['slug' => $slug], ['name' => $name]);
    }

    /**
     * @param array<string, mixed> $extra
     */
    private function attributeValue(int $productId, int $attributeId, string $slug, string $value, array $extra = []): AttributeValue
    {
        return AttributeValue::query()->updateOrCreate(
            [
                'product_id' => $productId,
                'attribute_id' => $attributeId,
                'slug' => $slug,
            ],
            array_merge([
                'value' => $value,
            ], $extra)
        );
    }

    /**
     * @param  array<int>  $attributeValueIds
     */
    private function upsertVariant(
        int $productId,
        string $sku,
        float $price,
        ?float $salePrice,
        int $stock,
        string $image,
        array $attributeValueIds
    ): void {
        sort($attributeValueIds);
        $signature = implode('-', $attributeValueIds);

        $variant = ProductVariant::query()->updateOrCreate(
            ['sku' => $sku],
            [
                'product_id' => $productId,
                'variant_signature' => $signature,
                'price' => $price,
                'sale_price' => $salePrice,
                'stock' => $stock,
                'image' => $image,
                'is_active' => true,
            ]
        );

        $variant->attributeValues()->sync($attributeValueIds);
    }
}
