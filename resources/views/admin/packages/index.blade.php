@extends('layouts.admin')

@section('title','Packages')
@section('header','Packages')

@section('content')
<div class="page-header">
    <a href="{{ route('admin.packages.create') }}" class="btn btn-primary">+ Create Package</a>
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
                @forelse($packages as $package)
                    <tr>
                        <td>{{ $package->name }}</td>
                        <td>Rp {{ number_format($package->price,0,',','.') }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.packages.show',$package) }}" class="action-btn action-show">Show</a>
                                <a href="{{ route('admin.packages.edit',$package) }}" class="action-btn action-edit">Edit</a>
                                <form action="{{ route('admin.packages.destroy',$package) }}" method="POST" onsubmit="return confirm('Delete this package?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="action-btn action-delete" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3"><div class="empty-state">No packages found.</div></td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination-container">{{ $packages->links() }}</div>
    </div>
</div>
@endsection
