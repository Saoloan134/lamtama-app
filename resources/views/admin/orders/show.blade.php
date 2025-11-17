@extends('layouts.admin')

@section('title', 'Order Details')
@section('header', 'Order Details')

@section('content')
<div class="content-wrapper">
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Order #{{ $order->id }}</h5>
                <div class="order-status {{ $order->status }}">
                    {{ ucfirst($order->status) }}
                </div>
            </div>
        </div>
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="detail-section">
                        <h6 class="section-title">Customer Information</h6>
                        <div class="detail-content">
                            <div class="detail-item">
                                <span class="label">Name:</span>
                                <span class="value">{{ $order->customer->name }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="label">Email:</span>
                                <span class="value">{{ $order->customer->email }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="label">Phone:</span>
                                <span class="value">{{ $order->customer->phone ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="detail-section">
                        <h6 class="section-title">Order Information</h6>
                        <div class="detail-content">
                            <div class="detail-item">
                                <span class="label">Package:</span>
                                <span class="value">{{ $order->package->name }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="label">Total Price:</span>
                                <span class="value">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="label">Scheduled Date:</span>
                                <span class="value">{{ $order->scheduled_at ? \Carbon\Carbon::parse($order->scheduled_at)->format('d M Y H:i') : '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                @if($order->notes)
                <div class="col-12">
                    <div class="detail-section">
                        <h6 class="section-title">Notes</h6>
                        <div class="detail-content">
                            <p class="notes">{{ $order->notes }}</p>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <div class="action-buttons mt-4 d-flex gap-2">
                <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-1"></i> Edit Order
                </a>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-light">
                    <i class="fas fa-arrow-left me-1"></i> Back to List
                </a>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .content-wrapper {
        max-width: 1000px;
        margin: 0 auto;
    }
    .section-title {
        color: #666;
        font-weight: 600;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #eee;
    }
    .detail-section {
        background: #f8f9fa;
        padding: 1.5rem;
        border-radius: 0.5rem;
        height: 100%;
    }
    .detail-content {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }
    .detail-item {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        padding-bottom: 0.5rem;
        border-bottom: 1px dashed #e0e0e0;
    }
    .detail-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .label {
        color: #666;
        font-weight: 500;
    }
    .value {
        font-weight: 600;
        color: #333;
    }
    .notes {
        color: #666;
        font-style: italic;
        margin: 0;
    }
    .order-status {
        padding: 0.35rem 0.75rem;
        border-radius: 1rem;
        font-size: 0.875rem;
        font-weight: 500;
    }
    .order-status.pending {
        background: #fff3cd;
        color: #856404;
    }
    .order-status.confirmed {
        background: #cce5ff;
        color: #004085;
    }
    .order-status.completed {
        background: #d4edda;
        color: #155724;
    }
    .order-status.cancelled {
        background: #f8d7da;
        color: #721c24;
    }
    .action-buttons {
        border-top: 1px solid #eee;
        padding-top: 1.5rem;
        margin-top: 2rem !important;
    }
</style>
@endpush

@push('scripts')
<script src="https://kit.fontawesome.com/your-kit-code.js" crossorigin="anonymous"></script>
@endpush
@endsection
