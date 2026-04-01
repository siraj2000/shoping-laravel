<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Attribute extends Model
{
    protected $fillable = [
        'name',
        'slug',
    ];

    public function values(): HasMany
    {
        return $this->hasMany(AttributeValue::class);
    }

    public function presetValues(): HasMany
    {
        return $this->hasMany(AttributePresetValue::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)->withTimestamps();
    }

    protected static function booted(): void
    {
        static::saving(function (self $attribute): void {
            if (blank($attribute->slug)) {
                $attribute->slug = Str::slug($attribute->name);
            }
        });
    }

    public function localName(): string
    {
        $key = 'shop.attribute_labels.'.$this->slug;
        $translated = __($key);

        return $translated !== $key ? $translated : $this->name;
    }
}
