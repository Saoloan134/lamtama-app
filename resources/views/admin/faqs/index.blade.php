@extends('layouts.admin')

@section('title','FAQs')
@section('header','FAQs')

@section('content')
<div class="page-header">
    <a href="{{ route('admin.faqs.create') }}" class="btn btn-primary">+ Create FAQ</a>
</div>
<div class="card">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Question</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($faqs as $faq)
                    <tr>
                        <td>{{ $faq->question }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.faqs.show',$faq) }}" class="action-btn action-show">Show</a>
                                <a href="{{ route('admin.faqs.edit',$faq) }}" class="action-btn action-edit">Edit</a>
                                <form action="{{ route('admin.faqs.destroy',$faq) }}" method="POST" onsubmit="return confirm('Delete this FAQ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="action-btn action-delete" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="2"><div class="empty-state">No FAQs found.</div></td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination-container">{{ $faqs->links() }}</div>
    </div>
</div>
@endsection
