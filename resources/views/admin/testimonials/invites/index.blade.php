@extends('layouts.admin')

@section('title', 'Testimonial Invites')
@section('header', 'Testimonial Invites')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span class="card-title fw-bold">All Invites</span>
    <a href="{{ route('admin.testimonial-invites.create') }}" class="btn btn-primary btn-sm">+ Create Invite</a>
  </div>
  <div class="card-body">
    @if (session('success'))
      <div class="alert" style="background:#ecfdf5;border:1px solid #bbf7d0;color:#166534;padding:12px;border-radius:6px;margin-bottom:12px;">{{ session('success') }}</div>
    @endif
    @if (session('error'))
      <div class="alert" style="background:#fff1f2;border:1px solid #fecaca;color:#991b1b;padding:12px;border-radius:6px;margin-bottom:12px;">{{ session('error') }}</div>
    @endif

    @if($invites->isEmpty())
      <div class="empty-state">No invites yet.</div>
    @else
      <div style="overflow-x:auto;">
        <table class="table">
          <thead>
            <tr>
              <th>#</th>
              <th>Customer</th>
              <th>Invite Link</th>
              <th>Expires</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($invites as $invite)
              <tr>
                <td>{{ $invite->id }}</td>
                <td>{{ $invite->customer->name }}</td>
                <td>
                  <input type="text" readonly class="input" value="{{ route('testimonial.invite.show', ['token' => $invite->token]) }}" onclick="this.select();document.execCommand('copy');" />
                </td>
                <td>{{ optional($invite->expires_at)->format('d M Y H:i') ?? '-' }}</td>
                <td>
                  @if($invite->used_at)
                    <span class="badge completed">Used</span>
                  @elseif($invite->expires_at && $invite->expires_at->isPast())
                    <span class="badge canceled">Expired</span>
                  @else
                    <span class="badge confirmed">Active</span>
                  @endif
                </td>
                <td class="actions">
                  @if(!$invite->used_at)
                    <form action="{{ route('admin.testimonial-invites.destroy', $invite) }}" method="POST" onsubmit="return confirm('Delete this invite?');" style="display:inline;">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="action-btn action-delete">Delete</button>
                    </form>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="pagination-container">{{ $invites->links() }}</div>
    @endif
  </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-status.css') }}">
@endpush
