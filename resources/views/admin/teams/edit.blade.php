@extends('layouts.admin')

@section('title','Edit Team')
@section('header','Edit Team')

@section('content')
<div class="card" style="max-width:900px;">
    <div class="card-header">Edit Team</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.teams.update',$team) }}" class="form-section">
            @csrf
            @method('PUT')
            
            <div class="form-grid">
                <div class="form-field">
                    <label for="name">Team Name <span style="color:#dc2626;">*</span></label>
                    <input id="name" type="text" name="name" class="input @error('name') error @enderror" required value="{{ old('name',$team->name) }}" placeholder="Team name">
                    @error('name')<div class="error-message">{{ $message }}</div>@enderror
                </div>

                <div class="form-field">
                    <label for="phone">Phone Number</label>
                    <input id="phone" type="tel" name="phone" class="input @error('phone') error @enderror" value="{{ old('phone',$team->phone) }}" placeholder="Phone number">
                    @error('phone')<div class="error-message">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-field">
                <label>Team Members</label>
                <div class="space-y-2">
                    @php $members = is_array($team->members) ? $team->members : []; @endphp
                    @for($i=0;$i<max(3,count($members));$i++)
                        <input type="text" name="members[]" class="input" value="{{ old('members.'.$i, $members[$i] ?? '') }}" placeholder="Member name">
                    @endfor
                </div>
                @error('members')<div class="error-message">{{ $message }}</div>@enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Team</button>
                <a href="{{ route('admin.teams.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
