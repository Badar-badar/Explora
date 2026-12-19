@extends('admin.layout.app')

@section('content')
    <form action="{{ route('admin.prompts') }}" method="GET" onsubmit="alert('Prompt updated (mock)'); window.location.href='{{ route('admin.prompts') }}'; return false;" class="space-y-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.prompts') }}" class="inline-flex h-9 w-9 items-center justify-center rounded-xl hover:bg-zinc-100 transition text-zinc-600 border border-zinc-200 bg-white">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-zinc-900">Edit Prompt</h1>
                <p class="text-sm text-zinc-500">{{ $prompt['text'] }}</p>
            </div>
            <div class="ml-auto">
                <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-semibold text-white bg-zinc-900 hover:bg-zinc-800 shadow-sm transition border-0">
                    <i data-lucide="save" class="h-4 w-4"></i> Save Changes
                </button>
            </div>
        </div>

        <div class="rounded-2xl border border-zinc-100 bg-white p-6 shadow-sm">
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Prompt</label>
                    <input type="text" value="{{ $prompt['text'] }}" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Category</label>
                    <input type="text" value="{{ $prompt['category'] }}" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Uses</label>
                    <input type="number" value="{{ $prompt['uses'] }}" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                </div>
            </div>
        </div>
    </form>
@endsection
