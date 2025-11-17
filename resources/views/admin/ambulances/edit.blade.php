@extends('layouts.admin')

@section('title','Edit Ambulance')
@section('header','Edit Ambulance')

@section('content')
<div class="card" style="max-width:900px;">
    <div class="card-header">Edit Ambulance</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.ambulances.update',$ambulance) }}" class="form-section">
            @csrf
            @method('PUT')
            
            <div class="form-grid">
                <div class="form-field">
                    <label for="name">Name <span style="color:#dc2626;">*</span></label>
                    <input id="name" type="text" name="name" class="input @error('name') error @enderror" value="{{ old('name',$ambulance->name) }}" placeholder="Vehicle name" required>
                    @error('name')<div class="error-message">{{ $message }}</div>@enderror
                </div>

                <div class="form-field">
                    <label for="plate_number">Plate Number <span style="color:#dc2626;">*</span></label>
                    <input id="plate_number" type="text" name="plate_number" class="input @error('plate_number') error @enderror" value="{{ old('plate_number',$ambulance->plate_number) }}" placeholder="B 1234 ABC" required>
                    @error('plate_number')<div class="error-message">{{ $message }}</div>@enderror
                </div>

                <div class="form-field">
                    <label for="driver_name">Driver Name</label>
                    <input id="driver_name" type="text" name="driver_name" class="input @error('driver_name') error @enderror" value="{{ old('driver_name',$ambulance->driver_name) }}" placeholder="Driver full name">
                    @error('driver_name')<div class="error-message">{{ $message }}</div>@enderror
                </div>

                <div class="form-field">
                    <label for="phone">Phone Number</label>
                    <input id="phone" type="tel" name="phone" class="input @error('phone') error @enderror" value="{{ old('phone',$ambulance->phone) }}" placeholder="08xxxxxxxxxx">
                    @error('phone')<div class="error-message">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-field">
                <label for="notes">Notes</label>
                <textarea id="notes" name="notes" class="textarea @error('notes') error @enderror" placeholder="Additional notes...">{{ old('notes',$ambulance->notes) }}</textarea>
                @error('notes')<div class="error-message">{{ $message }}</div>@enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Ambulance</button>
                <a href="{{ route('admin.ambulances.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
