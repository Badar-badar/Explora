@extends('admin.layout.app')

@section('content')
<form action="{{ route('admin.specifications.update', $specification) }}" method="POST" class="space-y-6">
    @csrf @method('PUT')
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.specifications') }}" class="btn btn-outline-secondary">Back</a>
        <div><h1 class="text-2xl font-bold tracking-tight">Edit Specification</h1><p class="text-sm text-muted-foreground">{{ $specification->group }} / {{ $specification->key }}</p></div>
        <button type="submit" class="btn btn-dark ms-auto">Save Changes</button>
    </div>
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="rounded-xl border bg-white p-6 shadow-sm">
        <h2 class="mb-4 font-semibold">Specification information</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            <label class="form-label">Group<input class="form-control" name="group" value="{{ old('group', $specification->group) }}" required></label>
            <label class="form-label">Key<input class="form-control" name="key" value="{{ old('key', $specification->key) }}" required></label>
            <label class="form-label">Type<select class="form-select" name="type" required>@foreach(['Text', 'Number', 'Boolean'] as $type)<option value="{{ $type }}" @selected(old('type', $specification->type) === $type)>{{ $type }}</option>@endforeach</select></label>
            <label class="form-label">Unit<input class="form-control" name="unit" value="{{ old('unit', $specification->unit) }}"></label>
            <label class="form-label">Sort order<input class="form-control" type="number" min="0" max="65535" name="sort_order" value="{{ old('sort_order', $specification->sort_order) }}"></label>
            <label class="form-label">Slug<input class="form-control" name="slug" value="{{ old('slug', $specification->slug) }}" required></label>
        </div>
    </div>
    <div class="flex justify-end gap-2"><a href="{{ route('admin.specifications') }}" class="btn btn-outline-secondary">Cancel</a><button type="submit" class="btn btn-dark">Save Changes</button></div>
</form>
@endsection
