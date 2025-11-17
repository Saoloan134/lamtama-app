@extends('layouts.admin')

@section('title','Create Team')
@section('header','Create Team')

@section('content')
<div class="card" style="max-width:900px;">
    <div class="card-header">Create Team</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.teams.store') }}" class="form-section">
            @csrf
            
            <div class="form-grid">
                <div class="form-field">
                    <label for="name">Team Name <span style="color:#dc2626;">*</span></label>
                    <input id="name" type="text" name="name" class="input @error('name') error @enderror" required value="{{ old('name') }}" placeholder="Team name">
                    @error('name')<div class="error-message">{{ $message }}</div>@enderror
                </div>

                <div class="form-field">
                    <label for="phone">Phone Number</label>
                    <input id="phone" type="tel" name="phone" class="input @error('phone') error @enderror" value="{{ old('phone') }}" placeholder="Phone number">
                    @error('phone')<div class="error-message">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-field">
                <label>Team Members</label>
                <div class="space-y-2">
                    <input type="text" name="members[]" class="input" placeholder="Member name">
                    <input type="text" name="members[]" class="input" placeholder="Member name">
                    <input type="text" name="members[]" class="input" placeholder="Member name">
                </div>
                @error('members')<div class="error-message">{{ $message }}</div>@enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Team</button>
                <a href="{{ route('admin.teams.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
