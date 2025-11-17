@extends('layouts.admin')

@section('title','Edit Vehicle')
@section('header','Edit Vehicle')

@section('content')
<div class="card" style="max-width:900px;">
    <div class="card-header">Edit Vehicle</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.vehicles.update',$vehicle) }}" class="form-section">
            @csrf
            @method('PUT')
            
            <div class="form-grid">
                <div class="form-field">
                    <label for="type">Vehicle Type <span style="color:#dc2626;">*</span></label>
                    <input id="type" type="text" name="type" class="input @error('type') error @enderror" value="{{ old('type',$vehicle->type) }}" placeholder="Vehicle type">
                    @error('type')<div class="error-message">{{ $message }}</div>@enderror
                </div>

                <div class="form-field">
                    <label for="plate_number">Plate Number</label>
                    <input id="plate_number" type="text" name="plate_number" class="input @error('plate_number') error @enderror" value="{{ old('plate_number',$vehicle->plate_number) }}" placeholder="Plate number">
                    @error('plate_number')<div class="error-message">{{ $message }}</div>@enderror
                </div>

                <div class="form-field">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="select input @error('status') error @enderror">
                        @foreach(['available','in_use','maintenance'] as $s)
                            <option value="{{ $s }}" @selected(old('status',$vehicle->status)==$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                        @endforeach
                    </select>
                    @error('status')<div class="error-message">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-field">
                <label for="notes">Notes</label>
                <textarea id="notes" name="notes" class="textarea @error('notes') error @enderror" placeholder="Vehicle notes...">{{ old('notes',$vehicle->notes) }}</textarea>
                @error('notes')<div class="error-message">{{ $message }}</div>@enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Vehicle</button>
                <a href="{{ route('admin.vehicles.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
