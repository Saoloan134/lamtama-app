@extends('layouts.admin')

@section('title','Edit Funeral')
@section('header','Edit Funeral')

@section('content')
<div class="card" style="max-width:900px;">
    <div class="card-header">Edit Funeral Service</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.funerals.update',$funeral) }}" class="form-section">
            @csrf
            @method('PUT')
            
            <div class="form-field">
                <label for="deceased_name">Deceased Name <span style="color:#dc2626;">*</span></label>
                <input id="deceased_name" type="text" name="deceased_name" class="input @error('deceased_name') error @enderror" required value="{{ old('deceased_name',$funeral->deceased_name) }}" placeholder="Full name of deceased">
                @error('deceased_name')<div class="error-message">{{ $message }}</div>@enderror
            </div>

            <div class="form-grid">
                <div class="form-field">
                    <label for="customer_id">Customer</label>
                    <select id="customer_id" name="customer_id" class="select input @error('customer_id') error @enderror">
                        <option value="">-- Select Customer (Optional) --</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" @selected(old('customer_id',$funeral->customer_id)==$c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    @error('customer_id')<div class="error-message">{{ $message }}</div>@enderror
                </div>

                <div class="form-field">
                    <label for="date_of_death">Date of Death</label>
                    <input id="date_of_death" type="date" name="date_of_death" class="input @error('date_of_death') error @enderror" value="{{ old('date_of_death', optional($funeral->date_of_death)->format('Y-m-d')) }}">
                    @error('date_of_death')<div class="error-message">{{ $message }}</div>@enderror
                </div>

                <div class="form-field">
                    <label for="burial_date">Burial Date</label>
                    <input id="burial_date" type="date" name="burial_date" class="input @error('burial_date') error @enderror" value="{{ old('burial_date', optional($funeral->burial_date)->format('Y-m-d')) }}">
                    @error('burial_date')<div class="error-message">{{ $message }}</div>@enderror
                </div>

                <div class="form-field">
                    <label for="status">Status <span style="color:#dc2626;">*</span></label>
                    <select id="status" name="status" class="select input @error('status') error @enderror" required>
                        <option value="">-- Select Status --</option>
                        @foreach(['scheduled','in_progress','completed','cancelled'] as $s)
                            <option value="{{ $s }}" @selected(old('status',$funeral->status)==$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                        @endforeach
                    </select>
                    @error('status')<div class="error-message">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-field">
                <label for="location">Burial Location</label>
                <input id="location" type="text" name="location" class="input @error('location') error @enderror" value="{{ old('location',$funeral->location) }}" placeholder="Cemetery or burial site location">
                @error('location')<div class="error-message">{{ $message }}</div>@enderror
            </div>

            <div class="form-field">
                <label for="notes">Notes</label>
                <textarea id="notes" name="notes" class="textarea @error('notes') error @enderror" placeholder="Additional details...">{{ old('notes',$funeral->notes) }}</textarea>
                @error('notes')<div class="error-message">{{ $message }}</div>@enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Funeral Service</button>
                <a href="{{ route('admin.funerals.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
