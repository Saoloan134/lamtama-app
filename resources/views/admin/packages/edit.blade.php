@extends('layouts.admin')

@section('title','Edit Package')
@section('header','Edit Package')

@section('content')
<div class="card" style="max-width:900px;">
    <div class="card-header">Edit Package</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.packages.update',$package) }}" class="form-section">
            @csrf
            @method('PUT')
            
            <div class="form-field">
                <label for="name">Package Name <span style="color:#dc2626;">*</span></label>
                <input id="name" type="text" name="name" class="input @error('name') error @enderror" required value="{{ old('name',$package->name) }}" placeholder="e.g., Standard Funeral Package">
                @error('name')<div class="error-message">{{ $message }}</div>@enderror
            </div>

            <div class="form-field">
                <label for="price">Price <span style="color:#dc2626;">*</span></label>
                <input id="price" type="number" step="0.01" name="price" class="input @error('price') error @enderror" value="{{ old('price',$package->price) }}" placeholder="0.00">
                @error('price')<div class="error-message">{{ $message }}</div>@enderror
            </div>

            <div class="form-field">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="textarea @error('description') error @enderror" placeholder="Package details and features...">{{ old('description',$package->description) }}</textarea>
                @error('description')<div class="error-message">{{ $message }}</div>@enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Package</button>
                <a href="{{ route('admin.packages.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
