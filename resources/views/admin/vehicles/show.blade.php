@extends('layouts.admin')

@section('title','Vehicle Details')
@section('header','Vehicle Details')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-2xl">
    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div><dt class="text-sm text-gray-500">Type</dt><dd class="font-medium">{{ $vehicle->type }}</dd></div>
        <div><dt class="text-sm text-gray-500">Plate</dt><dd class="font-medium">{{ $vehicle->plate_number }}</dd></div>
        <div><dt class="text-sm text-gray-500">Status</dt><dd class="font-medium">{{ ucfirst(str_replace('_',' ',$vehicle->status)) }}</dd></div>
        <div class="sm:col-span-2"><dt class="text-sm text-gray-500">Notes</dt><dd class="font-medium">{{ $vehicle->notes }}</dd></div>
    </dl>
    <div class="mt-4">
        <a href="{{ route('admin.vehicles.edit',$vehicle) }}" class="px-4 py-2 bg-amber-600 text-white rounded">Edit</a>
        <a href="{{ route('admin.vehicles.index') }}" class="px-4 py-2 border rounded">Back</a>
    </div>
</div>
@endsection
