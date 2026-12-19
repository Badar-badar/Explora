@extends('admin.layout.app')

@section('content')
<div class="grid gap-6 lg:grid-cols-[1fr_340px]">
    <section class="rounded-xl border bg-white p-5 shadow-sm">
        <h1 class="mb-1 text-2xl font-semibold">AI Prompts ({{ $prompts->count() }})</h1>
        <p class="mb-4 text-sm text-muted-foreground">Active prompts appear as suggestions on the AI Assistant page.</p>
        @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
        <div class="overflow-x-auto">
            <table class="table align-middle">
                <thead><tr><th>Prompt</th><th>Category</th><th>Uses</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                @forelse($prompts as $prompt)
                    <tr>
                        <td><div class="fw-semibold">{{ $prompt->text }}</div><small class="text-muted">{{ $prompt->slug }}</small></td>
                        <td>{{ $prompt->category }}</td><td>{{ $prompt->uses }}</td>
                        <td><span class="badge {{ $prompt->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $prompt->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.prompts.edit', $prompt->slug) }}">Edit</a>
                            <form action="{{ route('admin.prompts.destroy', $prompt) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this suggested prompt?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
                        </td>
                    </tr>
                @empty<tr><td colspan="5" class="text-muted">No prompts yet.</td></tr>@endforelse
                </tbody>
            </table>
        </div>
    </section>
    <section class="h-fit rounded-xl border bg-white p-5 shadow-sm">
        <h2 class="mb-3 text-lg font-semibold">Add prompt</h2>
        <form action="{{ route('admin.prompts.store') }}" method="POST" class="space-y-3">@csrf<input type="hidden" name="is_active" value="0">
            <label class="form-label">Prompt (up to 60 characters)<input class="form-control" name="text" value="{{ old('text') }}" maxlength="60" required></label>
            <label class="form-label">Category<input class="form-control" name="category" value="{{ old('category') }}" required></label>
            <label class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active', '1'))><span class="form-check-label">Show on AI page</span></label>
            <button class="btn btn-dark w-100">Add prompt</button>
        </form>
    </section>
</div>
@endsection
