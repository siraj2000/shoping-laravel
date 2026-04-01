<?php

namespace App\Support;

final class ColorMap
{
    /** @var array<string, string> English color name => hex */
    private const HEX = [
        'Ivory' => '#FFFFF0',
        'Clear' => '#D6EAF8',
        'Tan' => '#D2B48C',
        'Black' => '#1a1a1a',
        'Navy' => '#001f5b',
        'Red' => '#CC0000',
        'Natural' => '#F5DEB3',
        'Sage' => '#8FAF8B',
        'Silver' => '#C0C0C0',
        'Brown' => '#8B4513',
        'White' => '#FAFAFA',
        'Space Gray' => '#6D6D6D',
        'Walnut' => '#5C3A1E',
        'Cognac' => '#9A4522',
        'Stone' => '#928E85',
    ];

    public static function hex(?string $name): string
    {
        if ($name === null || $name === '') {
            return '#cbd5e1';
        }

        $trim = trim($name);
        if (str_starts_with($trim, '#')) {
            return strlen($trim) >= 4 ? $trim : '#cbd5e1';
        }

        return self::HEX[$trim] ?? '#cbd5e1';
    }

    public static function label(?string $englishName): string
    {
        if ($englishName === null || $englishName === '') {
            return '';
        }

        $key = self::translationKey(trim($englishName));

        return __('shop.colors.'.$key);
    }

    public static function translationKey(string $englishName): string
    {
        if ($englishName === 'Space Gray') {
            return 'space_gray';
        }

        return strtolower(str_replace(' ', '_', $englishName));
    }
}
