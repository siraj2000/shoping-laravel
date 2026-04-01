<?php

namespace App\Support;

class AttributePresetOptions
{
    /**
     * @return array<string, array<int, string>>
     */
    public static function all(): array
    {
        return [
            'color' => [
                'Black', 'White', 'Gray', 'Silver', 'Gold', 'Rose Gold', 'Blue', 'Navy', 'Sky Blue',
                'Red', 'Burgundy', 'Pink', 'Hot Pink', 'Purple', 'Lavender', 'Green', 'Olive', 'Lime',
                'Yellow', 'Orange', 'Brown', 'Beige', 'Cream', 'Ivory', 'Tan', 'Khaki', 'Maroon',
                'Teal', 'Turquoise', 'Cyan', 'Mint', 'Coral', 'Peach', 'Magenta', 'Violet', 'Indigo',
                'Charcoal', 'Graphite', 'Titanium', 'Bronze', 'Copper', 'Clear',
            ],
            'storage' => [
                '8GB', '16GB', '32GB', '64GB', '128GB', '256GB', '512GB', '1TB', '2TB',
            ],
            'ram' => [
                '2GB', '4GB', '6GB', '8GB', '12GB', '16GB', '24GB', '32GB',
            ],
            'size' => [
                'XS', 'Small', 'Medium', 'Large', 'XL', 'XXL', 'XXXL',
            ],
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function forSlug(string $slug): array
    {
        return self::all()[$slug] ?? [];
    }

    public static function isColorAttribute(string $slug): bool
    {
        return $slug === 'color';
    }

    public static function isChipAttribute(string $slug): bool
    {
        return in_array($slug, ['color', 'size', 'storage'], true);
    }

    public static function colorHex(string $value): string
    {
        return [
            'Black' => '#111111',
            'White' => '#ffffff',
            'Gray' => '#808080',
            'Silver' => '#c0c0c0',
            'Gold' => '#d4af37',
            'Rose Gold' => '#b76e79',
            'Blue' => '#2563eb',
            'Navy' => '#1e3a8a',
            'Sky Blue' => '#38bdf8',
            'Red' => '#dc2626',
            'Burgundy' => '#800020',
            'Pink' => '#ec4899',
            'Hot Pink' => '#ff69b4',
            'Purple' => '#9333ea',
            'Lavender' => '#c4b5fd',
            'Green' => '#16a34a',
            'Olive' => '#708238',
            'Lime' => '#84cc16',
            'Yellow' => '#facc15',
            'Orange' => '#f97316',
            'Brown' => '#8b5e3c',
            'Beige' => '#d6c2a1',
            'Cream' => '#fff4cc',
            'Ivory' => '#fffff0',
            'Tan' => '#d2b48c',
            'Khaki' => '#c3b091',
            'Maroon' => '#7f1d1d',
            'Teal' => '#0f766e',
            'Turquoise' => '#40e0d0',
            'Cyan' => '#06b6d4',
            'Mint' => '#98ff98',
            'Coral' => '#ff7f50',
            'Peach' => '#ffcba4',
            'Magenta' => '#d946ef',
            'Violet' => '#8b5cf6',
            'Indigo' => '#4f46e5',
            'Charcoal' => '#36454f',
            'Graphite' => '#4b5563',
            'Titanium' => '#8f9aa3',
            'Bronze' => '#cd7f32',
            'Copper' => '#b87333',
            'Clear' => 'linear-gradient(135deg, #ffffff 0%, #f3f4f6 50%, #d1d5db 100%)',
        ][$value] ?? '#6b7280';
    }

    public static function colorCode(string $value): ?string
    {
        return [
            'Black' => '#111111',
            'White' => '#ffffff',
            'Gray' => '#808080',
            'Silver' => '#c0c0c0',
            'Gold' => '#d4af37',
            'Rose Gold' => '#b76e79',
            'Blue' => '#2563eb',
            'Navy' => '#1e3a8a',
            'Sky Blue' => '#38bdf8',
            'Red' => '#dc2626',
            'Burgundy' => '#800020',
            'Pink' => '#ec4899',
            'Hot Pink' => '#ff69b4',
            'Purple' => '#9333ea',
            'Lavender' => '#c4b5fd',
            'Green' => '#16a34a',
            'Olive' => '#708238',
            'Lime' => '#84cc16',
            'Yellow' => '#facc15',
            'Orange' => '#f97316',
            'Brown' => '#8b5e3c',
            'Beige' => '#d6c2a1',
            'Cream' => '#fff4cc',
            'Ivory' => '#fffff0',
            'Tan' => '#d2b48c',
            'Khaki' => '#c3b091',
            'Maroon' => '#7f1d1d',
            'Teal' => '#0f766e',
            'Turquoise' => '#40e0d0',
            'Cyan' => '#06b6d4',
            'Mint' => '#98ff98',
            'Coral' => '#ff7f50',
            'Peach' => '#ffcba4',
            'Magenta' => '#d946ef',
            'Violet' => '#8b5cf6',
            'Indigo' => '#4f46e5',
            'Charcoal' => '#36454f',
            'Graphite' => '#4b5563',
            'Titanium' => '#8f9aa3',
            'Bronze' => '#cd7f32',
            'Copper' => '#b87333',
            'Clear' => '#ffffff',
        ][$value] ?? null;
    }
}
