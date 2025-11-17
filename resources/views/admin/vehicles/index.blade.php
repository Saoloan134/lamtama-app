@extends('layouts.admin')

@section('title','Vehicles')
@section('header','Vehicles')

@section('content')
<div class="page-header">
    <h2 class="m-0">Vehicles</h2>
    <a href="{{ route('admin.vehicles.create') }}" class="btn btn-primary">+ Create Vehicle</a>
</div>
<div class="card">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Plate</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vehicles as $vehicle)
                    <tr>
                        <td>{{ $vehicle->type }}</td>
                        <td>{{ $vehicle->plate_number }}</td>
                        <td>{{ ucfirst(str_replace('_',' ',$vehicle->status)) }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.vehicles.show',$vehicle) }}" class="action-btn action-show">Show</a>
                                <a href="{{ route('admin.vehicles.edit',$vehicle) }}" class="action-btn action-edit">Edit</a>
                                <form action="{{ route('admin.vehicles.destroy',$vehicle) }}" method="POST" onsubmit="return confirm('Delete this vehicle?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="action-btn action-delete" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4"><div class="empty-state">No vehicles found.</div></td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination-container">{{ $vehicles->links() }}</div>
    </div>
</div>
@endsection
