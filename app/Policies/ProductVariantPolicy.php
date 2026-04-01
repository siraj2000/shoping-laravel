<?php

namespace App\Policies;

use App\Models\ProductVariant;
use App\Models\User;

class ProductVariantPolicy
{
    public function view(User $user, ProductVariant $variant): bool
    {
        return $user->hasPermission('manage_inventory') || $user->hasPermission('manage_products');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('manage_inventory') || $user->hasPermission('manage_products');
    }

    public function update(User $user, ProductVariant $variant): bool
    {
        return $user->hasPermission('manage_inventory') || $user->hasPermission('manage_products');
    }

    public function delete(User $user, ProductVariant $variant): bool
    {
        return $user->hasPermission('manage_inventory') || $user->hasPermission('manage_products');
    }
}
