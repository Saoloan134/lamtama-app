@extends('layouts.admin')

@section('title','Funerals')
@section('header','Funerals')

@section('content')
<div class="page-header">
    <a href="{{ route('admin.funerals.create') }}" class="btn btn-primary">+ Create Funeral</a>
</div>
<div class="card">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Deceased</th>
                    <th>Customer</th>
                    <th>Burial Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($funerals as $funeral)
                    <tr>
                        <td>{{ $funeral->deceased_name }}</td>
                        <td>{{ $funeral->customer->name ?? '-' }}</td>
                        <td>{{ optional($funeral->burial_date)->format('Y-m-d') }}</td>
                        <td>{{ ucfirst($funeral->status) }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.funerals.show',$funeral) }}" class="action-btn action-show">Show</a>
                                <a href="{{ route('admin.funerals.edit',$funeral) }}" class="action-btn action-edit">Edit</a>
                                <form action="{{ route('admin.funerals.destroy',$funeral) }}" method="POST" onsubmit="return confirm('Delete this funeral?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="action-btn action-delete" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5"><div class="empty-state">No funerals found.</div></td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination-container">{{ $funerals->links() }}</div>
    </div>
</div>
@endsection
