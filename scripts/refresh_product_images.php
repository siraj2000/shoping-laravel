<?php

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$stamp = time();

/** @var array<string, string> $themes */
$themes = [
    'tech' => 'tech',
    'fashion' => 'fashion',
    'home-living' => 'home-living',
    'wellness' => 'wellness',
    'kitchen' => 'kitchen',
    'decor' => 'decor',
];

foreach (\App\Models\Category::query()->get() as $category) {
    $theme = $themes[$category->slug] ?? 'shop';
    $category->update([
        'image' => 'https://picsum.photos/seed/cat-'.$theme.'-'.$category->id.'-'.$stamp.'/1200/800',
    ]);
}

foreach (\App\Models\Product::query()->get() as $product) {
    $slug = optional($product->category)->slug;
    $theme = $themes[$slug] ?? 'shop';
    $product->update([
        'image' => 'https://picsum.photos/seed/prod-'.$theme.'-'.$product->id.'-'.$stamp.'/1000/1200',
    ]);
}

echo "Category and product images refreshed.\n";
