@extends('layouts.admin')

@section('title', 'Edit Order')
@section('header', 'Edit Order')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Edit Order #{{ $order->id }}</h5>
        </div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.orders.update', $order) }}">
            @csrf
            @method('PUT')
            
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="customer_id" class="required-label mb-2">Customer</label>
                        <select id="customer_id" name="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                            <option value="">-- Select Customer --</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}" @selected(old('customer_id',$order->customer_id)==$c->id)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                        @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="package_id" class="required-label mb-2">Package</label>
                        <select id="package_id" name="package_id" class="form-select @error('package_id') is-invalid @enderror" required>
                            <option value="">-- Select Package --</option>
                            @foreach($packages as $p)
                                <option value="{{ $p->id }}" @selected(old('package_id',$order->package_id)==$p->id)>{{ $p->name }}</option>
                            @endforeach
                        </select>
                        @error('package_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="status" class="required-label mb-2">Status</label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="">-- Select Status --</option>
                            @foreach(['pending','confirmed','completed','cancelled'] as $s)
                                <option value="{{ $s }}" @selected(old('status',$order->status)==$s)>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="total_price" class="form-label mb-2">Total Price</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input id="total_price" type="number" step="0.01" name="total_price" 
                                class="form-control @error('total_price') is-invalid @enderror"
                                value="{{ old('total_price',$order->total_price) }}" 
                                placeholder="0.00">
                        </div>
                        @error('total_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="scheduled_at" class="required-label mb-2">Scheduled At</label>
                        <input id="scheduled_at" type="datetime-local" name="scheduled_at" 
                            class="form-control @error('scheduled_at') is-invalid @enderror"
                            value="{{ old('scheduled_at', optional($order->scheduled_at)->format('Y-m-d\TH:i')) }}" 
                            required>
                        @error('scheduled_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="col-12">
                    <div class="form-group">
                        <label for="notes" class="form-label mb-2">Notes</label>
                        <textarea id="notes" name="notes" rows="4" 
                            class="form-control @error('notes') is-invalid @enderror" 
                            placeholder="Order notes...">{{ old('notes',$order->notes) }}</textarea>
                        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="border-top mt-4 pt-4">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="fas fa-save me-1"></i> Update Order
                </button>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-light">
                    <i class="fas fa-times me-1"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@push('styles')
<style>
    .required-label::after {
        content: '*';
        color: #dc2626;
        margin-left: 4px;
    }
    .form-group {
        margin-bottom: 0;
    }
    .invalid-feedback {
        font-size: 0.875rem;
    }
    .form-control, .form-select {
        padding: 0.5rem 0.75rem;
    }
    .input-group-text {
        background-color: #f8f9fa;
    }
</style>
@endpush

@push('scripts')
<script src="https://kit.fontawesome.com/your-kit-code.js" crossorigin="anonymous"></script>
@endpush

@push('styles')
<style>
    .content-wrapper {
        max-width: 900px;
        margin: 0 auto;
    }
    .required-label::after {
        content: '*';
        color: #dc2626;
        margin-left: 4px;
    }
    .form-group {
        margin-bottom: 1rem;
    }
    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
    }
    .invalid-feedback {
        color: #dc2626;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
    /* Improved button styles */
    .btn {
        padding: 0.5rem 1rem;
        border-radius: 0.375rem;
        font-weight: 500;
        transition: all 0.2s;
    }
    .btn-sm {
        padding: 0.4rem 0.75rem;
        font-size: 0.875rem;
    }
    .btn-primary {
        background-color: #2563eb;
        border-color: #2563eb;
        color: white;
    }
    .btn-primary:hover {
        background-color: #1d4ed8;
        border-color: #1d4ed8;
    }
    .btn-outline-primary {
        color: #2563eb;
        border-color: #2563eb;
        background-color: transparent;
    }
    .btn-outline-primary:hover {
        background-color: #2563eb;
        color: white;
    }
    .btn-outline-warning {
        color: #d97706;
        border-color: #d97706;
        background-color: transparent;
    }
    .btn-outline-warning:hover {
        background-color: #d97706;
        color: white;
    }
    .btn-outline-danger {
        color: #dc2626;
        border-color: #dc2626;
        background-color: transparent;
    }
    .btn-outline-danger:hover {
        background-color: #dc2626;
        color: white;
    }
    .btn i {
        margin-right: 0.375rem;
    }
</style>
@endpush
@endsection
