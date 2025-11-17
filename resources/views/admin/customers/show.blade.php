@extends('layouts.admin')

@section('title','Customer Details')
@section('header','Customer Details')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-2xl">
    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div><dt class="text-sm text-gray-500">Name</dt><dd class="font-medium">{{ $customer->name }}</dd></div>
        <div><dt class="text-sm text-gray-500">Email</dt><dd class="font-medium">{{ $customer->email }}</dd></div>
        <div><dt class="text-sm text-gray-500">Phone</dt><dd class="font-medium">{{ $customer->phone }}</dd></div>
        <div class="sm:col-span-2"><dt class="text-sm text-gray-500">Address</dt><dd class="font-medium">{{ $customer->address }}</dd></div>
    </dl>
    <div class="mt-4">
        <a href="{{ route('admin.customers.edit',$customer) }}" class="px-4 py-2 bg-amber-600 text-white rounded">Edit</a>
        <a href="{{ route('admin.customers.index') }}" class="px-4 py-2 border rounded">Back</a>
    </div>
</div>
@endsection
