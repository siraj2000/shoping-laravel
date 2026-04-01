<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'sku',
        'variant_signature',
        'price',
        'sale_price',
        'stock',
        'image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function attributeValues(): BelongsToMany
    {
        return $this->belongsToMany(
            AttributeValue::class,
            'attribute_value_product_variant',
            'product_variant_id',
            'attribute_value_id'
        )->withTimestamps();
    }

    public function cartLines(): HasMany
    {
        return $this->hasMany(Cart::class, 'product_variant_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'product_variant_id');
    }

    public function imageUrl(): string
    {
        return MediaUrl::public($this->image, $this->sku);
    }

    public function finalPrice(): float
    {
        return (float) ($this->sale_price ?? $this->price);
    }

    public function optionSummary(): string
    {
        return $this->attributeValues
            ->sortBy(fn (AttributeValue $v) => $v->attribute->name)
            ->map(fn (AttributeValue $v) => $v->attribute->name.': '.$v->value)
            ->implode(' / ');
    }
}
