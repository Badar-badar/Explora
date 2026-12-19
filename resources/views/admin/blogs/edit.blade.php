@extends('admin.layout.app')

@section('content')
    <form action="{{ route('admin.blogs') }}" method="GET" onsubmit="alert('{{ $blog['title'] }} updated (mock)'); window.location.href='{{ route('admin.blogs') }}'; return false;" class="space-y-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.blogs') }}" class="inline-flex h-9 w-9 items-center justify-center rounded-xl hover:bg-zinc-100 transition text-zinc-600 border border-zinc-200 bg-white">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-zinc-900">Edit Blog Post</h1>
                <p class="text-sm text-zinc-500">{{ $blog['title'] }}</p>
            </div>
            <div class="ml-auto">
                <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-semibold text-white bg-zinc-900 hover:bg-zinc-800 shadow-sm transition border-0">
                    <i data-lucide="save" class="h-4 w-4"></i> Save Changes
                </button>
            </div>
        </div>

        <div class="rounded-2xl border border-zinc-100 bg-white p-6 shadow-sm">
            <div class="grid gap-4 sm:grid-cols-2">
                <input type="text" value="{{ $blog['title'] }}" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300 sm:col-span-2">
                <input type="text" value="{{ $blog['category'] }}" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                <input type="text" value="{{ $blog['author'] }}" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                <select class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                    <option value="Active" {{ $blog['status'] === 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Draft" {{ $blog['status'] === 'Draft' ? 'selected' : '' }}>Draft</option>
                </select>
                <input type="text" value="{{ $blog['cover'] }}" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300 sm:col-span-2">
                <textarea rows="3" class="flex w-full rounded-xl border border-zinc-200 bg-transparent px-3.5 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300 sm:col-span-2">{{ $blog['excerpt'] }}</textarea>
                <textarea rows="8" class="flex w-full rounded-xl border border-zinc-200 bg-transparent px-3.5 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300 sm:col-span-2">{{ $blog['excerpt'] }}</textarea>
            </div>
        </div>
    </form>
@endsection
