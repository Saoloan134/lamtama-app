@extends('layouts.admin')

@section('title', 'Contact Messages')
@section('header', 'Contact Messages')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Contact Messages</h3>
    </div>
    <div class="card-body">
        @if($contacts->isEmpty())
            <div class="empty-state">
                No contact messages found.
            </div>
        @else
            <div style="overflow-x:auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Received At</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contacts as $contact)
                            <tr>
                                <td>{{ $contact->id }}</td>
                                <td>{{ $contact->name }}</td>
                                <td>{{ $contact->email }}</td>
                                <td>{{ Str::limit($contact->subject, 40) }}</td>
                                <td>{{ $contact->created_at->format('d M Y, H:i') }}</td>
                                <td>
                                    <span class="badge {{ $contact->status ?? 'new' }}">{{ ucfirst($contact->status ?? 'New') }}</span>
                                </td>
                                <td class="actions">
                                    <a href="{{ route('admin.contacts.show', $contact) }}" class="action-btn action-show">View</a>
                                    <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this message?');" style="display:inline;">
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
                {{ $contacts->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-status.css') }}">
@endpush
