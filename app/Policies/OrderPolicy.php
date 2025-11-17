<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(User $user, Order $order)
    {
        return $user->id === $order->customer_id || $user->is_admin;
    }

    public function update(User $user, Order $order)
    {
        return $user->id === $order->customer_id && $order->status === 'pending_verification';
    }

    public function delete(User $user, Order $order)
    {
        return $user->id === $order->customer_id && in_array($order->status, ['pending_verification', 'cancelled']);
    }
}
