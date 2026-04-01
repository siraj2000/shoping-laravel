<?php

namespace App\Policies;

use App\Models\StoreSetting;
use App\Models\User;

class StoreSettingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('manage_settings');
    }

    public function update(User $user, StoreSetting $storeSetting): bool
    {
        return $user->hasPermission('manage_settings');
    }
}
