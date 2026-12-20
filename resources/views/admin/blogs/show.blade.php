@extends('admin.layout.app')
@section('content')
<div class="mx-auto max-w-4xl space-y-5 rounded-2xl border bg-white p-6">
    <div class="flex items-center justify-between"><div><h1 class="text-2xl font-bold">{{ $blog->title }}</h1><p class="text-sm text-zinc-500">{{ $blog->category }} · {{ $blog->status }} · {{ $blog->author?->name ?? 'Editorial Team' }}</p></div><a href="{{ route('admin.blogs.edit', $blog->slug) }}" class="btn btn-dark">Edit</a></div>
    @if($blog->cover_image_url)<img src="{{ $blog->cover_image_url }}" alt="{{ $blog->title }}" class="max-h-80 w-full rounded-xl object-cover">@endif
    <p class="text-muted-foreground">{{ $blog->excerpt }}</p><article class="whitespace-pre-line">{{ $blog->content }}</article>
</div>
@endsection
