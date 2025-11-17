@extends('layouts.admin')

@section('title','Customers')
@section('header','Customers')

@section('content')
<div class="page-header">
    <a href="{{ route('admin.customers.create') }}" class="btn btn-primary">+ Create Customer</a>
    
</div>
<div class="card">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                    <tr>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.customers.show',$customer) }}" class="action-btn action-show">Show</a>
                                <a href="{{ route('admin.customers.edit',$customer) }}" class="action-btn action-edit">Edit</a>
                                <form action="{{ route('admin.customers.destroy',$customer) }}" method="POST" onsubmit="return confirm('Delete this customer?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="action-btn action-delete" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4"><div class="empty-state">No customers found.</div></td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination-container">{{ $customers->links() }}</div>
    </div>
    
</div>
@endsection
