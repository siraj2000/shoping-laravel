<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Support\AttributePresetOptions;
use Illuminate\Database\Seeder;

class AttributePresetValueSeeder extends Seeder
{
    public function run(): void
    {
        $presets = [
            'Color' => AttributePresetOptions::forSlug('color'),
            'Storage' => AttributePresetOptions::forSlug('storage'),
            'Size' => AttributePresetOptions::forSlug('size'),
            'RAM' => AttributePresetOptions::forSlug('ram'),
        ];

        foreach ($presets as $attributeName => $values) {
            $attribute = Attribute::query()->firstOrCreate(
                ['slug' => str($attributeName)->slug()->toString()],
                ['name' => $attributeName]
            );

            foreach ($values as $value) {
                $attribute->presetValues()->firstOrCreate([
                    'slug' => str($value)->slug()->toString(),
                ], [
                    'value' => $value,
                    'color_code' => AttributePresetOptions::isColorAttribute($attribute->slug)
                        ? AttributePresetOptions::colorCode($value)
                        : null,
                ]);
            }
        }
    }
}
