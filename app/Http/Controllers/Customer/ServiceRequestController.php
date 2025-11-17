<?php

namespace App\Http\Controllers\Customer;

use App\Http\Requests\Customer\ConfirmOrderRequest;
use App\Http\Requests\Customer\ScheduleRequest;
use App\Http\Requests\Customer\SelectPackageRequest;
use App\Http\Requests\Customer\UploadDocumentsRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Package;
use App\Services\DocumentService;
use App\Services\PricingService;
use App\Services\ScheduleService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ServiceRequestController
{
    protected $pricingService;
    protected $documentService;
    protected $scheduleService;

    public function __construct(
        PricingService $pricingService,
        DocumentService $documentService,
        ScheduleService $scheduleService
    ) {
        $this->pricingService = $pricingService;
        $this->documentService = $documentService;
        $this->scheduleService = $scheduleService;
        $this->middleware('auth');
    }

    // Step 1: Select Package
    public function start(Package $package)
    {
        if (!$package->is_active) {
            abort(404);
        }

        $package->load('addons');
        return view('customer.orders.step1_select', compact('package'));
    }

    public function storeStep1(SelectPackageRequest $request)
    {
        $package = Package::findOrFail($request->package_id);

        // Create order
        $order = Order::create([
            'customer_id' => auth()->id(),
            'package_id' => $package->id,
            'status' => 'pending_verification',
            'subtotal' => $package->price,
        ]);

        // Add order items (addons)
        if ($request->has('addons')) {
            foreach ($request->addons as $addonId) {
                $addon = \App\Models\Addon::find($addonId);
                if ($addon) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'addon_id' => $addon->id,
                        'qty' => 1,
                        'price' => $addon->price,
                        'line_total' => $addon->price,
                    ]);
                }
            }
        }

        // Calculate pricing
        $pricing = $this->pricingService->calculateOrderPrice($order, $request->addons ?? []);
        $order->update($pricing);

        return redirect()->route('order.step2', ['order_id' => $order->id]);
    }

    // Step 2: Upload Documents
    public function uploadDocuments(Request $request)
    {
        $orderId = $request->query('order_id');
        $order = Order::findOrFail($orderId);
        $this->authorize('update', $order);

        return view('customer.orders.step2_documents', compact('order'));
    }

    public function storeStep2(UploadDocumentsRequest $request)
    {
        $orderId = $request->input('order_id');
        $order = Order::findOrFail($orderId);
        $this->authorize('update', $order);

        try {
            $this->documentService->uploadMultipleDocuments(
                $order,
                $request->file('documents'),
                $request->input('document_types')
            );

            return redirect()->route('order.step3', ['order_id' => $order->id]);
        } catch (\Exception $e) {
            return back()->withError($e->getMessage());
        }
    }

    // Step 3: Schedule & Location
    public function schedule(Request $request)
    {
        $orderId = $request->query('order_id');
        $order = Order::findOrFail($orderId);
        $this->authorize('update', $order);

        $availableDates = $this->scheduleService->getAvailableDates();
        return view('customer.orders.step3_schedule', compact('order', 'availableDates'));
    }

    public function storeStep3(ScheduleRequest $request)
    {
        $orderId = $request->input('order_id');
        $order = Order::findOrFail($orderId);
        $this->authorize('update', $order);

        $datetime = Carbon::createFromFormat(
            'Y-m-d H:i',
            $request->scheduled_date . ' ' . $request->scheduled_time
        );

        if (!$this->scheduleService->scheduleOrder($order, $datetime, $request->location_address)) {
            return back()->withError('Jadwal tidak tersedia. Silakan pilih waktu lain.');
        }

        $order->update([
            'location_address' => $request->location_address,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return redirect()->route('order.review', ['order_id' => $order->id]);
    }

    // Review Order
    public function review(Request $request)
    {
        $orderId = $request->query('order_id');
        $order = Order::findOrFail($orderId);
        $this->authorize('view', $order);

        $order->load(['package', 'items.addon', 'documents']);
        $pricing = $this->pricingService->calculateOrderPrice($order);

        return view('customer.orders.review', compact('order', 'pricing'));
    }

    // Confirm Order
    public function confirm(ConfirmOrderRequest $request)
    {
        $orderId = $request->input('order_id');
        $order = Order::findOrFail($orderId);
        $this->authorize('update', $order);

        $order->update([
            'payment_method' => $request->payment_method,
            'status' => 'verified',
            'verified_at' => now(),
        ]);

        // TODO: Redirect to payment gateway
        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Pesanan berhasil dibuat. Silakan lanjutkan pembayaran.');
    }
}
