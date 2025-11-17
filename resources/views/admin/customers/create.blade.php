@extends('layouts.admin')

@section('title','Create Customer')
@section('header','Create Customer')

@section('content')
<div class="card" style="max-width:900px;">
    <div class="card-header">New Customer</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.customers.store') }}" class="form-section">
            @csrf
            
            <div class="form-grid">
                <div class="form-field">
                    <label for="name">Full Name <span style="color:#dc2626;">*</span></label>
                    <input id="name" type="text" name="name" class="input @error('name') error @enderror" required value="{{ old('name') }}" placeholder="Customer full name">
                    @error('name')<div class="error-message">{{ $message }}</div>@enderror
                </div>

                <div class="form-field">
                    <label for="email">Email Address</label>
                    <input id="email" type="email" name="email" class="input @error('email') error @enderror" value="{{ old('email') }}" placeholder="email@example.com">
                    @error('email')<div class="error-message">{{ $message }}</div>@enderror
                </div>

                <div class="form-field">
                    <label for="phone">Phone Number</label>
                    <input id="phone" type="tel" name="phone" class="input @error('phone') error @enderror" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
                    @error('phone')<div class="error-message">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-field">
                <label for="address">Address</label>
                <textarea id="address" name="address" class="textarea @error('address') error @enderror" placeholder="Full address...">{{ old('address') }}</textarea>
                @error('address')<div class="error-message">{{ $message }}</div>@enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Customer</button>
                <a href="{{ route('admin.customers.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
