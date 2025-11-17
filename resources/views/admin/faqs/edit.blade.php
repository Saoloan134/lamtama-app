@extends('layouts.admin')

@section('title','Edit FAQ')
@section('header','Edit FAQ')

@section('content')
<div class="card" style="max-width:900px;">
    <div class="card-header">Edit FAQ</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.faqs.update',$faq) }}" class="form-section">
            @csrf
            @method('PUT')
            
            <div class="form-field">
                <label for="question">Question <span style="color:#dc2626;">*</span></label>
                <input id="question" type="text" name="question" class="input @error('question') error @enderror" required value="{{ old('question',$faq->question) }}" placeholder="Enter the frequently asked question">
                @error('question')<div class="error-message">{{ $message }}</div>@enderror
            </div>

            <div class="form-field">
                <label for="answer">Answer <span style="color:#dc2626;">*</span></label>
                <textarea id="answer" name="answer" class="textarea @error('answer') error @enderror" required placeholder="Provide a detailed answer...">{{ old('answer',$faq->answer) }}</textarea>
                @error('answer')<div class="error-message">{{ $message }}</div>@enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update FAQ</button>
                <a href="{{ route('admin.faqs.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
