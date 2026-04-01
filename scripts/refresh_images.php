<?php

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

foreach (\App\Models\Category::query()->get() as $category) {
    $category->update([
        'image' => 'https://picsum.photos/seed/category-'.$category->id.'/1200/800',
    ]);
}

foreach (\App\Models\Product::query()->get() as $product) {
    $product->update([
        'image' => 'https://picsum.photos/seed/product-'.$product->id.'/900/1100',
    ]);
}

echo "Images refreshed.\n";
