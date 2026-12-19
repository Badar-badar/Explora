@extends('admin.layout.app')
@section('content')
<div class="rounded-xl border bg-white p-5 shadow-sm"><h1 class="mb-4 text-2xl font-semibold">Manage Reviews</h1>
    @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
    <div class="overflow-x-auto"><table class="table align-middle"><thead><tr><th>Reviewer</th><th>Device</th><th>Review</th><th>Rating</th><th>Status</th><th>Actions</th></tr></thead><tbody>
    @forelse($comments as $comment)<tr><td>{{ $comment->name ?: $comment->user?->name ?: 'Guest' }}<br><small>{{ $comment->email }}</small></td><td>{{ $comment->mobile?->brand?->name }} {{ $comment->mobile?->model }}</td><td>{{ $comment->body }}</td><td>{{ $comment->rating }}/5</td><td>{{ $comment->status }}</td><td class="text-nowrap">@if($comment->status !== 'Active')<form class="d-inline" method="POST" action="{{ route('admin.comments.approve', $comment) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-success">Approve</button></form>@endif <form class="d-inline" method="POST" action="{{ route('admin.comments.reject', $comment) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-secondary">Reject</button></form> <form class="d-inline" method="POST" action="{{ route('admin.comments.destroy', $comment) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>@empty<tr><td colspan="6">No reviews yet.</td></tr>@endforelse
    </tbody></table></div>
</div>
@endsection
