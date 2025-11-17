@extends('layouts.admin')

@section('title','Ambulances')
@section('header','Ambulances')

@section('content')
<div class="page-header">
        <a href="{{ route('admin.ambulances.create') }}" class="btn btn-primary">+ Create Ambulance</a>
</div>
<div class="card">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Plate</th>
                    <th>Driver</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ambulances as $ambulance)
                    <tr>
                        <td>{{ $ambulance->name }}</td>
                        <td>{{ $ambulance->plate_number }}</td>
                        <td>{{ $ambulance->driver_name }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.ambulances.show',$ambulance) }}" class="action-btn action-show">Show</a>
                                <a href="{{ route('admin.ambulances.edit',$ambulance) }}" class="action-btn action-edit">Edit</a>
                                <form action="{{ route('admin.ambulances.destroy',$ambulance) }}" method="POST" onsubmit="return confirm('Delete this ambulance?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="action-btn action-delete" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4"><div class="empty-state">No ambulances found.</div></td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination-container">{{ $ambulances->links() }}</div>
    </div>
</div>
@endsection
