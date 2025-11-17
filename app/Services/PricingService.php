<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;

class PricingService
{
    protected const TAX_RATE = 0.10; // 10% tax

    public function calculateOrderPrice(Order $order, array $addonIds = []): array
    {
        $subtotal = $order->package->price ?? 0;
        
        // Add addon prices
        foreach ($addonIds as $addonId) {
            $orderItem = OrderItem::where('order_id', $order->id)
                ->where('addon_id', $addonId)
                ->first();
            if ($orderItem) {
                $subtotal += $orderItem->line_total;
            }
        }

        $tax = $subtotal * self::TAX_RATE;
        $discount = $order->discount ?? 0;
        $total = $subtotal + $tax - $discount;

        return [
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => $discount,
            'total' => max($total, 0), // Ensure total is not negative
        ];
    }

    public function applyDiscount(Order $order, string $promoCode): bool
    {
        // TODO: Implement promo code logic
        // For now, just return false
        return false;
    }

    public function getTaxRate(): float
    {
        return self::TAX_RATE;
    }
}
