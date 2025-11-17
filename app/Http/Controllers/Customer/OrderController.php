<?php

namespace App\Http\Controllers\Customer;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController
{
    public function index()
    {
        // Get orders for current user or their customer record
        $query = Order::query();
        
        // If user is admin, show all orders; otherwise show user's orders
        if (!auth()->user()->is_admin ?? false) {
            $query->where('customer_id', auth()->id());
        }
        
        $orders = $query->with(['package', 'statusHistories'])
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);

        $order->load(['package', 'items.addon', 'documents', 'statusHistories.changedBy']);

        return view('customer.orders.show', compact('order'));
    }
}
