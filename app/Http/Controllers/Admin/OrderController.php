<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Package;
use App\Models\Customer;
use App\Models\User;
use App\Models\OrderStatusHistory;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['customer', 'package'])->latest();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by customer
        if ($request->filled('customer')) {
            $query->whereHas('customer', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->customer . '%')
                  ->orWhere('email', 'like', '%' . $request->customer . '%');
            });
        }

        // Filter by date
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        $orders = $query->paginate(15);
        $staff = User::whereIn('role', ['staff', 'admin'])->where('id', '!=', auth()->id())->get();

        return view('admin.orders.manage', compact('orders', 'staff'));
    }

    public function verify(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'status' => 'required|in:confirmed,cancelled',
            'notes' => 'nullable|string|max:500',
            'assigned_staff' => 'nullable|exists:users,id',
        ]);

        $order = Order::findOrFail($validated['order_id']);

        // Update order status
        $order->update([
            'status' => $validated['status'],
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        // Create status history record
        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => $validated['status'],
            'changed_by' => auth()->id(),
            'notes' => $validated['notes'] ?? null,
        ]);

        // Assign staff if provided
        if ($validated['assigned_staff']) {
            $order->update(['assigned_staff_id' => $validated['assigned_staff']]);
        }

        return redirect()->route('admin.orders.index')
            ->with('success', 'Order ' . $validated['status'] . ' successfully');
    }

    public function create()
    {
        $customers = Customer::all();
        $packages = Package::all();
        return view('admin.orders.create', compact('customers', 'packages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'package_id' => 'required|exists:packages,id',
            'scheduled_at' => 'required|date',
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'total_price' => 'required|numeric',
            'notes' => 'nullable|string'
        ]);

        Order::create($validated);

        return redirect()->route('admin.orders.index')
            ->with('success', 'Order created successfully');
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'package', 'items', 'documents', 'statusHistories']);
        $staff = User::whereIn('role', ['staff', 'admin'])->where('id', '!=', auth()->id())->get();
        return view('admin.orders.show', compact('order', 'staff'));
    }

    public function edit(Order $order)
    {
        $customers = Customer::all();
        $packages = Package::all();
        return view('admin.orders.edit', compact('order', 'customers', 'packages'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'package_id' => 'required|exists:packages,id',
            'scheduled_at' => 'required|date',
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'total_price' => 'required|numeric',
            'notes' => 'nullable|string'
        ]);

        $order->update($validated);

        return redirect()->route('admin.orders.index')
            ->with('success', 'Order updated successfully');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled'
        ]);

        $order->update(['status' => $validated['status']]);

        return redirect()->route('admin.orders.index')
            ->with('success', 'Order status updated to ' . ucfirst($validated['status']));
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Order deleted successfully');
    }
}