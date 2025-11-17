@extends('layouts.admin')

@section('title','Coffins')
@section('header','Coffins')

@section('content')
<div class="page-header">
        <a href="{{ route('admin.coffins.create') }}" class="btn btn-primary">+ Create Coffin</a>
    </div>
    <div class="card">
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($coffins as $coffin)
                        <tr>
                            <td>{{ $coffin->name }}</td>
                            <td>Rp {{ number_format($coffin->price,0,',','.') }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.coffins.show',$coffin) }}" class="action-btn action-show">Show</a>
                                    <a href="{{ route('admin.coffins.edit',$coffin) }}" class="action-btn action-edit">Edit</a>
                                    <form action="{{ route('admin.coffins.destroy',$coffin) }}" method="POST" onsubmit="return confirm('Delete this coffin?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="action-btn action-delete" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3"><div class="empty-state">No coffins found.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
