@extends('layouts.app')

@section('content')
<header class="main-header">
    <h1>Package Management</h1>
    <div class="user-profile">
        <a href="{{ route('admin.packages.create') }}" class="create-btn">Add New Package</a>
    </div>
</header>

<div class="filters">
    <div class="filter-group">
        <label for="packageName">Package Name</label>
        <input type="text" id="packageName" placeholder="Search by name">
    </div>
    <div class="filter-group">
        <label for="priceRange">Price Range</label>
        <select id="priceRange">
            <option value="">All Prices</option>
            <option value="0-1000000">Under 1M</option>
            <option value="1000000-5000000">1M - 5M</option>
            <option value="5000000-10000000">5M - 10M</option>
            <option value="10000000+">Over 10M</option>
        </select>
    </div>
    <div class="filter-group">
        <label for="status">Status</label>
        <select id="status">
            <option value="">All Status</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>
    </div>
</div>

<div class="data-table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th><input type="checkbox" id="selectAll"></th>
                <th>Package ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($packages as $package)
            <tr>
                <td><input type="checkbox"></td>
                <td>#{{ $package->id }}</td>
                <td>{{ $package->name }}</td>
                <td>{{ Str::limit($package->description, 50) }}</td>
                <td>Rp {{ number_format($package->price, 0, ',', '.') }}</td>
                <td><span class="status-badge {{ $package->status }}">{{ ucfirst($package->status) }}</span></td>
                <td>
                    <a href="{{ route('admin.packages.edit', $package->id) }}" class="edit-btn">Edit</a>
                    <a href="{{ route('admin.packages.show', $package->id) }}" class="view-btn">View</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $packages->links() }}
</div>
@endsection