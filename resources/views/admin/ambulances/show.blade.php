@extends('layouts.admin')

@section('title','Ambulance Details')
@section('header','Ambulance Details')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-2xl">
    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div><dt class="text-sm text-gray-500">Name</dt><dd class="font-medium">{{ $ambulance->name }}</dd></div>
        <div><dt class="text-sm text-gray-500">Plate</dt><dd class="font-medium">{{ $ambulance->plate_number }}</dd></div>
        <div><dt class="text-sm text-gray-500">Driver</dt><dd class="font-medium">{{ $ambulance->driver_name }}</dd></div>
        <div><dt class="text-sm text-gray-500">Phone</dt><dd class="font-medium">{{ $ambulance->phone }}</dd></div>
        <div class="sm:col-span-2"><dt class="text-sm text-gray-500">Notes</dt><dd class="font-medium">{{ $ambulance->notes }}</dd></div>
    </dl>
    <div class="mt-4">
        <a href="{{ route('admin.ambulances.edit',$ambulance) }}" class="px-4 py-2 bg-amber-600 text-white rounded">Edit</a>
        <a href="{{ route('admin.ambulances.index') }}" class="px-4 py-2 border rounded">Back</a>
    </div>
</div>
@endsection
