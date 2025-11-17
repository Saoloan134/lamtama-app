@extends('layouts.admin')

@section('title','Create Order')
@section('header','Create Order')

@section('content')
<div class="card" style="max-width:900px;">
    <div class="card-header">New Order</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.orders.store') }}" class="form-section">
            @csrf
            
            <div class="form-grid">
                <div class="form-field">
                    <label for="customer_id">Customer <span style="color:#dc2626;">*</span></label>
                    <select id="customer_id" name="customer_id" class="select input @error('customer_id') error @enderror" required>
                        <option value="">-- Select Customer --</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" @selected(old('customer_id')==$c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    @error('customer_id')<div class="error-message">{{ $message }}</div>@enderror
                </div>

                <div class="form-field">
                    <label for="package_id">Package <span style="color:#dc2626;">*</span></label>
                    <select id="package_id" name="package_id" class="select input @error('package_id') error @enderror" required>
                        <option value="">-- Select Package --</option>
                        @foreach($packages as $p)
                            <option value="{{ $p->id }}" @selected(old('package_id')==$p->id)>{{ $p->name }}</option>
                        @endforeach
                    </select>
                    @error('package_id')<div class="error-message">{{ $message }}</div>@enderror
                </div>

                <div class="form-field">
                    <label for="status">Status <span style="color:#dc2626;">*</span></label>
                    <select id="status" name="status" class="select input @error('status') error @enderror" required>
                        <option value="">-- Select Status --</option>
                        @foreach(['pending','confirmed','completed','cancelled'] as $s)
                            <option value="{{ $s }}" @selected(old('status')==$s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                    @error('status')<div class="error-message">{{ $message }}</div>@enderror
                </div>

                <div class="form-field">
                    <label for="total_price">Total Price</label>
                    <input id="total_price" type="number" step="0.01" name="total_price" class="input @error('total_price') error @enderror" value="{{ old('total_price', 0) }}" placeholder="0.00">
                    @error('total_price')<div class="error-message">{{ $message }}</div>@enderror
                </div>

                <div class="form-field">
                    <label for="scheduled_at">Scheduled At</label>
                    <input id="scheduled_at" type="datetime-local" name="scheduled_at" class="input @error('scheduled_at') error @enderror" value="{{ old('scheduled_at') }}">
                    @error('scheduled_at')<div class="error-message">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-field">
                <label for="notes">Notes</label>
                <textarea id="notes" name="notes" class="textarea @error('notes') error @enderror" placeholder="Order notes...">{{ old('notes') }}</textarea>
                @error('notes')<div class="error-message">{{ $message }}</div>@enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Order</button>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
