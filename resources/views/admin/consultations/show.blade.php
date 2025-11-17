@extends('layouts.admin')

@section('title', 'View Consultation Request')
@section('header', 'View Consultation Request')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Request from {{ $consultation->customer->name ?? 'N/A' }}</h3>
    </div>
    <div class="card-body">
        <div class="form-grid" style="grid-template-columns: 1fr 2fr; gap: 24px;">
            <div class="form-section">
                <p><strong>Customer:</strong><br>{{ $consultation->customer->name ?? 'N/A' }}</p>
                <p><strong>Email:</strong><br>{{ $consultation->customer->email ?? 'N/A' }}</p>
                <p><strong>Phone:</strong><br>{{ $consultation->customer->phone ?? 'N/A' }}</p>
                <p><strong>Requested:</strong><br>{{ $consultation->created_at->format('d M Y, H:i A') }}</p>
                
                <form action="{{ route('admin.consultations.update', $consultation) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-field">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="select">
                            <option value="pending" {{ $consultation->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="scheduled" {{ $consultation->status == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                            <option value="completed" {{ $consultation->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $consultation->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="scheduled_at">Scheduled At</label>
                        <input type="datetime-local" name="scheduled_at" id="scheduled_at" class="input" value="{{ $consultation->scheduled_at ? \Carbon\Carbon::parse($consultation->scheduled_at)->format('Y-m-d\TH:i') : '' }}">
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </div>
                </form>
            </div>
            <div class="form-section">
                <p><strong>Subject:</strong><br>{{ $consultation->subject }}</p>
                <p><strong>Details:</strong></p>
                <div style="background-color: #f7f7f7; border: 1px solid #e0e0e0; border-radius: 8px; padding: 16px; min-height: 150px; white-space: pre-wrap;">
                    {{ $consultation->details }}
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer" style="padding: 16px; text-align: right;">
        <a href="{{ route('admin.consultations.index') }}" class="btn btn-outline">Back to List</a>
    </div>
</div>
@endsection
