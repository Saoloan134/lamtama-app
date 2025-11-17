@extends('layouts.admin')

@section('title', 'View Contact Message')
@section('header', 'View Contact Message')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Message from {{ $contact->name }}</h3>
    </div>
    <div class="card-body">
        <div class="form-grid" style="grid-template-columns: 1fr 2fr; gap: 24px;">
            <div class="form-section">
                <p><strong>Name:</strong><br>{{ $contact->name }}</p>
                <p><strong>Email:</strong><br>{{ $contact->email }}</p>
                <p><strong>Phone:</strong><br>{{ $contact->phone ?? 'Not provided' }}</p>
                <p><strong>Received:</strong><br>{{ $contact->created_at->format('d M Y, H:i A') }}</p>
                
                <form action="{{ route('admin.contacts.update', $contact) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-field">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="select">
                            <option value="new" {{ $contact->status == 'new' ? 'selected' : '' }}>New</option>
                            <option value="processing" {{ $contact->status == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="resolved" {{ $contact->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="notes">Admin Notes</label>
                        <textarea name="notes" id="notes" class="textarea" rows="4">{{ $contact->notes }}</textarea>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </div>
                </form>
            </div>
            <div class="form-section">
                <p><strong>Subject:</strong><br>{{ $contact->subject }}</p>
                <p><strong>Message:</strong></p>
                <div style="background-color: #f7f7f7; border: 1px solid #e0e0e0; border-radius: 8px; padding: 16px; min-height: 200px; white-space: pre-wrap;">
                    {{ $contact->message }}
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer" style="padding: 16px; text-align: right;">
        <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline">Back to List</a>
    </div>
</div>
@endsection
