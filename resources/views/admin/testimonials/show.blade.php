@extends('layouts.admin')

@section('title', 'View Testimonial')
@section('header', 'View Testimonial')

@section('content')
<div class="card">
    <div class="card-header">
    <h3 class="card-title">Testimonial from {{ $testimonial->customer->name ?? $testimonial->customer_name ?? 'N/A' }}</h3>
    </div>
    <div class="card-body">
        <div class="form-grid" style="grid-template-columns: 1fr 2fr; gap: 24px;">
            <div class="form-section">
                <p><strong>Customer:</strong><br>{{ $testimonial->customer->name ?? $testimonial->customer_name ?? 'N/A' }}</p>
                <p><strong>Rating:</strong><br>
                    @for ($i = 0; $i < 5; $i++)
                        <span style="color: {{ $i < $testimonial->rating ? '#f59e0b' : '#d1d5db' }}; font-size: 1.5rem;">★</span>
                    @endfor
                </p>
                <p><strong>Submitted:</strong><br>{{ $testimonial->created_at->format('d M Y, H:i A') }}</p>
                
                <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-field">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="select">
                            <option value="pending" {{ $testimonial->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ $testimonial->status == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ $testimonial->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </div>
                </form>
            </div>
            <div class="form-section">
                <p><strong>Testimonial:</strong></p>
                <div style="background-color: #f7f7f7; border: 1px solid #e0e0e0; border-radius: 8px; padding: 16px; min-height: 150px; white-space: pre-wrap; line-height: 1.6;">
                    {{ $testimonial->message ?? $testimonial->content }}
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer" style="padding: 16px; text-align: right;">
        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline">Back to List</a>
    </div>
</div>
@endsection
