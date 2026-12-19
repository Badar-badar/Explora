@extends('admin.layout.app')

@section('content')
<form action="{{ route('admin.prompts.update', $prompt) }}" method="POST" class="space-y-6">
    @csrf @method('PUT')
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.prompts') }}" class="btn btn-outline-secondary">Back</a>
        <div><h1 class="text-2xl font-bold tracking-tight">Edit Prompt</h1><p class="text-sm text-muted-foreground">{{ $prompt->text }}</p></div>
        <button type="submit" class="btn btn-dark ms-auto">Save Changes</button>
    </div>
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="rounded-xl border bg-white p-6 shadow-sm">
        <div class="grid gap-4 sm:grid-cols-2">
            <label class="form-label sm:col-span-2">Prompt<input class="form-control" name="text" value="{{ old('text', $prompt->text) }}" maxlength="60" required></label>
            <label class="form-label">Category<input class="form-control" name="category" value="{{ old('category', $prompt->category) }}" required></label>
            <label class="form-label">Slug<input class="form-control" name="slug" value="{{ old('slug', $prompt->slug) }}" required></label>
            <div class="form-text sm:col-span-2">Selected {{ $prompt->uses }} times. Usage count updates when users select this prompt on the AI Assistant page.</div>
            <label class="form-check sm:col-span-2"><input type="hidden" name="is_active" value="0"><input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active', $prompt->is_active))><span class="form-check-label">Show on AI page</span></label>
        </div>
    </div>
    <div class="flex justify-end gap-2"><a href="{{ route('admin.prompts') }}" class="btn btn-outline-secondary">Cancel</a><button type="submit" class="btn btn-dark">Save Changes</button></div>
</form>
@endsection
