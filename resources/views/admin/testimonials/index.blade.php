@extends('layouts.admin')

@section('title', 'Testimonials')
@section('header', 'Testimonials')

@section('content')
<div class="card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;">
        <h3 class="card-title">All Testimonials</h3>
        <a href="{{ route('admin.testimonial-invites.create') }}" class="btn btn-primary btn-sm">+ Create Invite</a>
    </div>
    <div class="card-body">
        @if($testimonials->isEmpty())
            <div class="empty-state">
                No testimonials found.
            </div>
        @else
            <div style="overflow-x:auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Rating</th>
                            <th>Submitted At</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($testimonials as $testimonial)
                            <tr>
                                <td>{{ $testimonial->id }}</td>
                                <td>{{ $testimonial->customer->name ?? $testimonial->customer_name ?? 'N/A' }}</td>
                                <td>{{ $testimonial->rating }} / 5</td>
                                <td>{{ $testimonial->created_at->format('d M Y') }}</td>
                                <td>
                                    <span class="badge {{ $testimonial->status }}">{{ ucfirst($testimonial->status) }}</span>
                                </td>
                                <td class="actions">
                                    <a href="{{ route('admin.testimonials.show', $testimonial) }}" class="action-btn action-show">View</a>
                                    <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" onsubmit="return confirm('Are you sure?');" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn action-delete">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 20px;">
                {{ $testimonials->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-status.css') }}">
@endpush
