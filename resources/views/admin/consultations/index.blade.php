@extends('layouts.admin')

@section('title', 'Consultation Requests')
@section('header', 'Consultation Requests')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Consultation Requests</h3>
    </div>
    <div class="card-body">
        @if($consultations->isEmpty())
            <div class="empty-state">
                No consultation requests found.
            </div>
        @else
            <div style="overflow-x:auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Subject</th>
                            <th>Requested At</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($consultations as $consultation)
                            <tr>
                                <td>{{ $consultation->id }}</td>
                                <td>{{ $consultation->customer->name ?? 'N/A' }}</td>
                                <td>{{ $consultation->subject }}</td>
                                <td>{{ $consultation->created_at->format('d M Y, H:i') }}</td>
                                <td>
                                    <span class="badge {{ $consultation->status }}">{{ ucfirst($consultation->status) }}</span>
                                </td>
                                <td class="actions">
                                    <a href="{{ route('admin.consultations.show', $consultation) }}" class="action-btn action-show">View</a>
                                    <form action="{{ route('admin.consultations.destroy', $consultation) }}" method="POST" onsubmit="return confirm('Are you sure?');" style="display:inline;">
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
                {{ $consultations->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-status.css') }}">
@endpush
