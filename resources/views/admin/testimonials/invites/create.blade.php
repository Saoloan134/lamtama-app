@extends('layouts.admin')

@section('title', 'Create Testimonial Invite')
@section('header', 'Create Testimonial Invite')

@section('content')
<div class="card">
  <div class="card-header">
    <span class="card-title fw-bold">New Invite</span>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ route('admin.testimonial-invites.store') }}" class="form-grid" style="grid-template-columns: 1fr 1fr;">
      @csrf
      <div class="form-field">
        <label for="customer_id">Customer</label>
        <select id="customer_id" name="customer_id" class="select">
          <option value="" hidden>Select customer</option>
          @foreach($customers as $c)
            <option value="{{ $c->id }}" {{ (old('customer_id') ?? $prefillCustomer) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
          @endforeach
        </select>
        @error('customer_id')<div class="error-message">{{ $message }}</div>@enderror
      </div>

      <div class="form-field">
        <label for="expires_in_days">Expires In (Days)</label>
        <input type="number" id="expires_in_days" name="expires_in_days" class="input" placeholder="14" min="1" max="60" value="{{ old('expires_in_days', 14) }}">
        @error('expires_in_days')<div class="error-message">{{ $message }}</div>@enderror
      </div>

      <div class="form-actions" style="grid-column: 1 / -1;">
        <button type="submit" class="btn btn-primary">Create Invite</button>
        <a href="{{ route('admin.testimonial-invites.index') }}" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
