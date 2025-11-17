@extends('layouts.admin')

@section('title','FAQ Details')
@section('header','FAQ Details')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-2xl">
    <dl class="grid grid-cols-1 gap-4">
        <div><dt class="text-sm text-gray-500">Question</dt><dd class="font-medium">{{ $faq->question }}</dd></div>
        <div><dt class="text-sm text-gray-500">Answer</dt><dd class="font-medium">{{ $faq->answer }}</dd></div>
    </dl>
    <div class="mt-4">
        <a href="{{ route('admin.faqs.edit',$faq) }}" class="px-4 py-2 bg-amber-600 text-white rounded">Edit</a>
        <a href="{{ route('admin.faqs.index') }}" class="px-4 py-2 border rounded">Back</a>
    </div>
</div>
@endsection
