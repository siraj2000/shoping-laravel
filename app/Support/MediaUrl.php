<?php

namespace App\Support;

class MediaUrl
{
    /**
     * Resolve a stored image value: full http(s) URL, or path under storage/public.
     */
    public static function public(?string $path, string $placeholderLabel = 'Product'): string
    {
        $path = $path !== null ? trim($path) : '';

        if ($path === '') {
            return 'https://placehold.co/640x720/e2e8f0/64748b?text='.rawurlencode($placeholderLabel);
        }

        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        $normalized = ltrim($path, '/');

        // Support both legacy saved values ("storage/products/...") and new values ("products/...").
        if (str_starts_with($normalized, 'storage/')) {
            $normalized = substr($normalized, strlen('storage/'));
        }

        return asset('storage/'.$normalized);
    }
}
