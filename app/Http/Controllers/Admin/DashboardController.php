<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Aggregate metrics (align with dashboard view variables)
        $totalCustomers = \App\Models\Customer::count();
        $totalOrders = \App\Models\Order::count();
        $totalPackages = \App\Models\Package::count();
        $totalRevenue = \App\Models\Order::sum('total_price');
        $totalAmbulances = \App\Models\Ambulance::count();
        $totalCoffins = \App\Models\Coffin::count();
        $totalFunerals = \App\Models\Funeral::count();
        $totalConsultations = class_exists(\App\Models\Consultation::class) ? \App\Models\Consultation::count() : 0;

        // Recent orders (with relations if available)
        $recentOrders = \App\Models\Order::with(['customer', 'package'])
            ->latest()
            ->take(10)
            ->get();

        // Recent consultations
        $recentConsultations = \App\Models\Consultation::with('customer')
            ->latest()
            ->take(10)
            ->get();

        // Sales table with filters (customer, order_id, start_date, end_date)
        $salesQuery = $this->buildSalesQuery($request);
        $sales = $salesQuery->latest()->paginate(10)->withQueryString();
        $filters = $request->only(['customer','order_id','start_date','end_date']);

        return view('admin.dashboard', compact(
            'totalCustomers',
            'totalOrders',
            'totalPackages',
            'totalRevenue',
            'totalAmbulances',
            'totalCoffins',
            'totalFunerals',
            'totalConsultations',
            'recentOrders',
            'recentConsultations',
            'sales',
            'filters'
        ));
    }

    private function buildSalesQuery(Request $request)
    {
        $q = \App\Models\Order::with(['customer','package']);
        if ($request->filled('customer')) {
            $customer = $request->string('customer')->toString();
            $q->whereHas('customer', function($qb) use ($customer) {
                $qb->where('name','like',"%{$customer}%");
            });
        }
        if ($request->filled('order_id')) {
            $q->where('id', $request->input('order_id'));
        }
        if ($request->filled('start_date')) {
            $q->whereDate('created_at', '>=', $request->input('start_date'));
        }
        if ($request->filled('end_date')) {
            $q->whereDate('created_at', '<=', $request->input('end_date'));
        }
        return $q;
    }

    public function export(Request $request): StreamedResponse
    {
        $orders = $this->buildSalesQuery($request)->latest()->get();

        $filename = 'sales-export-'.now()->format('Ymd-His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($orders) {
            $handle = fopen('php://output', 'w');
            // CSV Headers
            fputcsv($handle, ['Order ID','Date','Customer','Package','Status','Total Price']);
            foreach ($orders as $o) {
                fputcsv($handle, [
                    $o->id,
                    optional($o->created_at)->format('Y-m-d'),
                    optional($o->customer)->name,
                    optional($o->package)->name,
                    $o->status,
                    $o->total_price,
                ]);
            }
            fclose($handle);
        };

        return response()->streamDownload($callback, $filename, $headers);
    }
}
