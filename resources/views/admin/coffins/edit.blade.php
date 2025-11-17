@extends('layouts.admin')

@section('title','Edit Coffin')
@section('header','Edit Coffin')

@section('content')
<div class="card" style="max-width:900px;">
    <div class="card-header">Edit Coffin</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.coffins.update',$coffin) }}" class="form-section">
            @csrf
            @method('PUT')
            
            <div class="form-field">
                <label for="name">Coffin Name <span style="color:#dc2626;">*</span></label>
                <input id="name" type="text" name="name" class="input @error('name') error @enderror" required value="{{ old('name',$coffin->name) }}" placeholder="e.g., Premium Wooden Coffin">
                @error('name')<div class="error-message">{{ $message }}</div>@enderror
            </div>

            <div class="form-field">
                <label for="price">Price <span style="color:#dc2626;">*</span></label>
                <input id="price" type="number" step="0.01" name="price" class="input @error('price') error @enderror" value="{{ old('price',$coffin->price) }}" placeholder="0.00">
                @error('price')<div class="error-message">{{ $message }}</div>@enderror
            </div>

            <div class="form-field">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="textarea @error('description') error @enderror" placeholder="Coffin details and specifications...">{{ old('description',$coffin->description) }}</textarea>
                @error('description')<div class="error-message">{{ $message }}</div>@enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Coffin</button>
                <a href="{{ route('admin.coffins.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
