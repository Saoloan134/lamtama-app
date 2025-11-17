@extends('layouts.admin')

@section('title', 'Manage Orders')
@section('header', 'Order Management')

@section('content')
<div class="orders-management">
    <!-- Filter and Search -->
    <div class="card mb-4">
        <div class="card-header bg-white">
            <h6 class="mb-0">Filters</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="pending_verification" {{ request('status') == 'pending_verification' ? 'selected' : '' }}>Pending Verification</option>
                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Customer</label>
                    <input type="text" name="customer" class="form-control" placeholder="Search customer..." value="{{ request('customer') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date Range</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0">All Orders</h6>
            <span class="badge bg-primary">{{ $orders->total() }} Orders</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Package</th>
                        <th>Scheduled Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr data-order-id="{{ $order->id }}">
                        <td><strong>#{{ $order->id }}</strong></td>
                        <td>
                            <div>
                                <p class="mb-0"><strong>{{ $order->customer->name }}</strong></p>
                                <small class="text-muted">{{ $order->customer->email }}</small>
                            </div>
                        </td>
                        <td>{{ $order->package->name ?? 'N/A' }}</td>
                        <td>{{ optional($order->scheduled_at)->format('d M Y H:i') ?? '-' }}</td>
                        <td><strong>Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong></td>
                        <td>
                            <span class="badge bg-{{ $order->status == 'pending_verification' ? 'warning' : ($order->status == 'confirmed' ? 'info' : ($order->status == 'completed' ? 'success' : 'danger')) }}">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-success me-2" data-bs-toggle="modal" data-bs-target="#verifyModal" onclick="setOrderId({{ $order->id }})" title="Verified Order">
                                <i class="fas fa-check"></i> Verified
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="if(confirm('Delete order #{{ $order->id }}?')) { document.getElementById('delete-form-{{ $order->id }}').submit(); }" title="Delete Order">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                            <form id="delete-form-{{ $order->id }}" action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            No orders found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-light">
            {{ $orders->links() }}
        </div>
    </div>
</div>



@push('styles')
<style>
    .orders-management {
        padding: 1.5rem;
    }
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
    }
    
    /* Minimalist Form Inputs */
    .form-select:focus,
    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    .form-select:hover,
    .form-control:hover {
        border-color: #c4b5fd;
    }

    .fw-600 {
        font-weight: 600;
    }
    
    .fw-700 {
        font-weight: 700;
    }
</style>
@endpush


@endsection
