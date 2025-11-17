@extends('layouts.admin')

@section('title','Funeral Details')
@section('header','Funeral Details')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-3xl">
    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div><dt class="text-sm text-gray-500">Deceased</dt><dd class="font-medium">{{ $funeral->deceased_name }}</dd></div>
        <div><dt class="text-sm text-gray-500">Customer</dt><dd class="font-medium">{{ $funeral->customer->name ?? '-' }}</dd></div>
        <div><dt class="text-sm text-gray-500">Date of Death</dt><dd class="font-medium">{{ optional($funeral->date_of_death)->format('Y-m-d') }}</dd></div>
        <div><dt class="text-sm text-gray-500">Burial Date</dt><dd class="font-medium">{{ optional($funeral->burial_date)->format('Y-m-d') }}</dd></div>
        <div class="sm:col-span-2"><dt class="text-sm text-gray-500">Location</dt><dd class="font-medium">{{ $funeral->location }}</dd></div>
        <div class="sm:col-span-2"><dt class="text-sm text-gray-500">Notes</dt><dd class="font-medium">{{ $funeral->notes }}</dd></div>
        <div><dt class="text-sm text-gray-500">Status</dt><dd class="font-medium">{{ ucfirst(str_replace('_',' ',$funeral->status)) }}</dd></div>
    </dl>
    <div class="mt-4">
        <a href="{{ route('admin.funerals.edit',$funeral) }}" class="px-4 py-2 bg-amber-600 text-white rounded">Edit</a>
        <a href="{{ route('admin.funerals.index') }}" class="px-4 py-2 border rounded">Back</a>
    </div>
</div>
@endsection
