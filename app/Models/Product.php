<?php

namespace App\Models;

use App\Support\ColorMap;
use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'name_ar',
        'slug',
        'description',
        'base_price',
        'description_ar',
        'price',
        'old_price',
        'quantity',
        'image',
        'color',
        'color_ar',
        'status',
        'featured',
        'has_variants',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'price' => 'decimal:2',
            'old_price' => 'decimal:2',
            'status' => 'boolean',
            'featured' => 'boolean',
            'has_variants' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function attributeValues(): HasMany
    {
        return $this->hasMany(AttributeValue::class);
    }

    public function attributes(): BelongsToMany
    {
        return $this->belongsToMany(Attribute::class)->withTimestamps();
    }

    public function favoritedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function imageUrl(): string
    {
        return MediaUrl::public($this->image, Str::limit($this->localName(), 20, ''));
    }

    public function localName(): string
    {
        if (app()->getLocale() === 'ar' && filled($this->name_ar)) {
            return $this->name_ar;
        }

        return $this->name;
    }

    public function localDescription(): string
    {
        if (app()->getLocale() === 'ar' && filled($this->description_ar)) {
            return $this->description_ar;
        }

        return (string) $this->description;
    }

    public function localColor(): string
    {
        if (app()->getLocale() === 'ar' && filled($this->color_ar)) {
            return $this->color_ar;
        }

        return $this->color ? ColorMap::label($this->color) : '';
    }
}
