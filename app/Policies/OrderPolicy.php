<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('manage_orders');
    }

    public function view(User $user, Order $order): bool
    {
        return $user->hasPermission('manage_orders') || $order->user_id === $user->id;
    }

    public function update(User $user, Order $order): bool
    {
        return $user->hasPermission('manage_orders');
    }

    public function export(User $user): bool
    {
        return $user->hasPermission('export_orders');
    }

    public function changeStatus(User $user, Order $order): bool
    {
        return $user->hasPermission('change_order_status');
    }
}
