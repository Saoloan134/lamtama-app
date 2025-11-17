@extends('layouts.admin')

@section('title','Teams')
@section('header','Teams')

@section('content')
<div class="page-header">
    <a href="{{ route('admin.teams.create') }}" class="btn btn-primary">+ Create Team</a>
</div>
<div class="card">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Members</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($teams as $team)
                    <tr>
                        <td>{{ $team->name }}</td>
                        <td>{{ $team->phone }}</td>
                        <td>{{ is_array($team->members) ? implode(', ', $team->members) : '-' }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.teams.show',$team) }}" class="action-btn action-show">Show</a>
                                <a href="{{ route('admin.teams.edit',$team) }}" class="action-btn action-edit">Edit</a>
                                <form action="{{ route('admin.teams.destroy',$team) }}" method="POST" onsubmit="return confirm('Delete this team?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="action-btn action-delete" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4"><div class="empty-state">No teams found.</div></td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination-container">{{ $teams->links() }}</div>
    </div>
</div>
@endsection
