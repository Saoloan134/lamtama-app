<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Package;
use App\Models\Coffin;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // show order form for a selected package
    public function create(Package $package)
    {
        return view('orders.create', compact('package'));
    }

    // store order submitted by public
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'package_id' => 'nullable|exists:packages,id',
            'coffin_id' => 'nullable|exists:coffins,id',
            'deceased_name' => 'required|string|max:255',
            'date_of_death' => 'required|date',
            'scheduled_at' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        // Get package_id and coffin_id with null defaults
        $package_id = $request->input('package_id');
        $coffin_id = $request->input('coffin_id');

        // At least one must be selected
        if (!$package_id && !$coffin_id) {
            return back()->withErrors(['product' => 'Pilih paket atau peti jenazah']);
        }

        // create or find customer by email
        $customer = Customer::firstOrCreate(
            ['email' => $validated['email']],
            ['name' => $validated['name'], 'phone' => $validated['phone']]
        );

        $total_price = 0;
        
        if ($package_id) {
            $package = Package::findOrFail($package_id);
            $total_price = $package->price;
        }
        
        if ($coffin_id) {
            $coffin = Coffin::findOrFail($coffin_id);
            $total_price = $coffin->price;
        }

        $order = Order::create([
            'customer_id' => $customer->id,
            'package_id' => $package_id,
            'coffin_id' => $coffin_id,
            'scheduled_at' => $validated['scheduled_at'],
            'total_price' => $total_price,
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
            'deceased_name' => $validated['deceased_name'],
            'date_of_death' => $validated['date_of_death'],
        ]);

        return redirect()->route('public.orders.thankyou', $order->id);
    }

    public function thankyou(Order $order)
    {
        return view('orders.thankyou', compact('order'));
    }
}
