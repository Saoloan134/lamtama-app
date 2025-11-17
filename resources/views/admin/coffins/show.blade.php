@extends('layouts.admin')

@section('title','Coffin Details')
@section('header','Coffin Details')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-2xl">
    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div><dt class="text-sm text-gray-500">Name</dt><dd class="font-medium">{{ $coffin->name }}</dd></div>
        <div><dt class="text-sm text-gray-500">Price</dt><dd class="font-medium">Rp {{ number_format($coffin->price,0,',','.') }}</dd></div>
        <div class="sm:col-span-2"><dt class="text-sm text-gray-500">Description</dt><dd class="font-medium">{{ $coffin->description }}</dd></div>
    </dl>
    <div class="mt-4">
        <a href="{{ route('admin.coffins.edit',$coffin) }}" class="px-4 py-2 bg-amber-600 text-white rounded">Edit</a>
        <a href="{{ route('admin.coffins.index') }}" class="px-4 py-2 border rounded">Back</a>
    </div>
</div>
@endsection
