@extends('admin.layout.app')
@section('content')
<div class="rounded-xl border bg-white p-5 shadow-sm">
    <div class="mb-4 flex items-center justify-between"><div><h1 class="text-2xl font-semibold">Manage Blogs</h1><p class="text-sm text-muted-foreground">{{ $articles->count() }} articles</p></div><a href="{{ route('admin.blogs.create') }}" class="btn btn-dark">New Post</a></div>
    @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="overflow-x-auto"><table class="table align-middle"><thead><tr><th>Article</th><th>Category</th><th>Author</th><th>Updated</th><th>Status</th><th>Actions</th></tr></thead><tbody>
    @forelse($articles as $article)<tr><td><div class="flex items-center gap-3">@if($article->cover_image_url)<img src="{{ $article->cover_image_url }}" alt="" class="h-12 w-16 rounded object-cover">@endif<div><strong>{{ $article->title }}</strong><div class="text-xs text-muted-foreground">{{ $article->excerpt }}</div></div></div></td><td>{{ $article->category }}</td><td>{{ $article->author?->name ?? 'Editorial Team' }}</td><td>{{ $article->updated_at->format('M j, Y') }}</td><td>{{ $article->status }}</td><td class="text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.blogs.show', $article->slug) }}">Preview</a> <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.blogs.edit', $article->slug) }}">Edit</a><form class="d-inline" method="POST" action="{{ route('admin.blogs.publication', $article->slug) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-primary">{{ $article->status === 'Active' ? 'Unpublish' : 'Publish' }}</button></form><form class="d-inline" method="POST" action="{{ route('admin.blogs.destroy', $article->slug) }}" onsubmit="return confirm('Delete this article?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>@empty<tr><td colspan="6" class="text-center text-muted">No articles yet.</td></tr>@endforelse
    </tbody></table></div>
</div>
@endsection
