@extends('layouts.admin')

@section('title','Edit Customer')
@section('header','Edit Customer')

@section('content')
<div class="card" style="max-width:900px;">
    <div class="card-header">Edit Customer</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.customers.update',$customer) }}" class="form-section">
            @csrf
            @method('PUT')
            
            <div class="form-grid">
                <div class="form-field">
                    <label for="name">Full Name <span style="color:#dc2626;">*</span></label>
                    <input id="name" type="text" name="name" class="input @error('name') error @enderror" required value="{{ old('name',$customer->name) }}" placeholder="Customer full name">
                    @error('name')<div class="error-message">{{ $message }}</div>@enderror
                </div>

                <div class="form-field">
                    <label for="email">Email Address</label>
                    <input id="email" type="email" name="email" class="input @error('email') error @enderror" value="{{ old('email',$customer->email) }}" placeholder="email@example.com">
                    @error('email')<div class="error-message">{{ $message }}</div>@enderror
                </div>

                <div class="form-field">
                    <label for="phone">Phone Number</label>
                    <input id="phone" type="tel" name="phone" class="input @error('phone') error @enderror" value="{{ old('phone',$customer->phone) }}" placeholder="08xxxxxxxxxx">
                    @error('phone')<div class="error-message">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-field">
                <label for="address">Address</label>
                <textarea id="address" name="address" class="textarea @error('address') error @enderror" placeholder="Full address...">{{ old('address',$customer->address) }}</textarea>
                @error('address')<div class="error-message">{{ $message }}</div>@enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Customer</button>
                <a href="{{ route('admin.customers.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
