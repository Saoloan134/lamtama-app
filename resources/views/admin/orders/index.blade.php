@extends('layouts.admin')

@section('title', 'Orders')
@section('header', 'Orders')

@section('content')
<div class="content-wrapper">
    <div class="page-header mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="page-title mb-0">Manage Orders</h5>
            <a href="{{ route('admin.orders.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus me-1"></i> Create New Order
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="py-3">Order ID</th>
                            <th class="py-3">Customer</th>
                            <th class="py-3">Package</th>
                            <th class="py-3">Status</th>
                            <th class="py-3">Total</th>
                            <th class="py-3">Date</th>
                            <th class="py-3 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td class="py-3">#{{ $order->id }}</td>
                                <td class="py-3">
                                    <div class="d-flex align-items-center">
                                        <div>
                                            <div class="fw-medium">{{ $order->customer->name ?? '-' }}</div>
                                            <div class="small text-muted">{{ $order->customer->email ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3">{{ $order->package->name ?? '-' }}</td>
                                <td class="py-3">
                                    <span class="status-badge status-{{ $order->status }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="py-3">Rp {{ number_format($order->total_price,0,',','.') }}</td>
                                <td class="py-3">
                                    <div class="small">
                                        {{ $order->created_at->format('d M Y') }}
                                        <div class="text-muted">{{ $order->created_at->format('H:i') }}</div>
                                    </div>
                                </td>
                                <td class="py-3">
                                    <div class="actions-inline">
                                        <a href="{{ route('admin.orders.show', $order) }}" 
                                            class="action-btn view-btn" 
                                            title="View Details" aria-label="View">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        @if($order->status === 'pending')
                                            <form action="{{ route('admin.orders.updateStatus', $order) }}" 
                                                method="POST" 
                                                class="actions-inline-form" 
                                                style="display:inline;">
                                                @csrf
                                                <input type="hidden" name="status" value="confirmed">
                                                <button type="submit" 
                                                    class="action-btn confirm-btn" 
                                                    title="Confirm Order" aria-label="Confirm">
                                                    <i class="fa-solid fa-check"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.orders.updateStatus', $order) }}" 
                                                method="POST" 
                                                class="actions-inline-form" 
                                                onsubmit="return confirm('Are you sure you want to cancel this order?')"
                                                style="display:inline;">
                                                @csrf
                                                <input type="hidden" name="status" value="cancelled">
                                                <button type="submit" 
                                                    class="action-btn cancel-btn" 
                                                    title="Cancel Order" aria-label="Cancel">
                                                    <i class="fa-solid fa-ban"></i>
                                                </button>
                                            </form>
                                        @elseif($order->status === 'confirmed')
                                            <form action="{{ route('admin.orders.updateStatus', $order) }}" 
                                                method="POST" 
                                                class="actions-inline-form"
                                                style="display:inline;">
                                                @csrf
                                                <input type="hidden" name="status" value="completed">
                                                <button type="submit" 
                                                    class="action-btn complete-btn" 
                                                    title="Complete Order" aria-label="Complete">
                                                    <i class="fa-solid fa-check-double"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.orders.updateStatus', $order) }}" 
                                                method="POST" 
                                                class="actions-inline-form" 
                                                onsubmit="return confirm('Are you sure you want to cancel this order?')"
                                                style="display:inline;">
                                                @csrf
                                                <input type="hidden" name="status" value="cancelled">
                                                <button type="submit" 
                                                    class="action-btn cancel-btn" 
                                                    title="Cancel Order" aria-label="Cancel">
                                                    <i class="fa-solid fa-ban"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('admin.orders.edit', $order) }}" 
                                            class="action-btn edit-btn" 
                                            title="Edit Order" aria-label="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <form action="{{ route('admin.orders.destroy', $order) }}" 
                                            method="POST" 
                                            class="actions-inline-form" 
                                            onsubmit="return confirm('Are you sure you want to delete this order?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                class="action-btn delete-btn" 
                                                title="Delete Order" aria-label="Delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="empty-state">
                                        <i class="fa-solid fa-inbox fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No orders found.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
</div>

@push('styles')
<style>
    .content-wrapper {
        max-width: 1200px;
        margin: 0 auto;
    }
    .status-badge {
        padding: 0.35rem 0.75rem;
        border-radius: 1rem;
        font-size: 0.875rem;
        font-weight: 500;
        display: inline-block;
    }
    .status-pending {
        background: #fff3cd;
        color: #856404;
    }
    .status-confirmed {
        background: #cce5ff;
        color: #004085;
    }
    .status-completed {
        background: #d4edda;
        color: #155724;
    }
    .status-cancelled {
        background: #f8d7da;
        color: #721c24;
    }
    .empty-state {
        padding: 2rem;
        text-align: center;
    }
    .btn-sm {
        padding: 0.25rem 0.5rem;
    }
    .table > :not(caption) > * > * {
        padding: 1rem;
        background-color: var(--bs-table-bg);
        border-bottom-width: 1px;
        box-shadow: inset 0 0 0 9999px var(--bs-table-accent-bg);
    }
    .table-light {
        background-color: #f8f9fa;
    }
</style>
@endpush

@push('scripts')
<script src="https://kit.fontawesome.com/your-kit-code.js" crossorigin="anonymous"></script>
@endpush
@endsection
