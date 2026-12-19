@extends('admin.layout.app')

@section('content')
<div class="grid gap-6 lg:grid-cols-[1fr_340px]">
    <section class="rounded-xl border bg-white p-5 shadow-sm">
        <h1 class="mb-1 text-2xl font-semibold">Specifications ({{ $specifications->count() }})</h1>
        <p class="mb-4 text-sm text-muted-foreground">Definitions are available in mobile create and edit forms.</p>
        @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
        <div class="overflow-x-auto">
            <table class="table align-middle">
                <thead><tr><th>Group / key</th><th>Type</th><th>Unit</th><th>Mobiles</th><th>Actions</th></tr></thead>
                <tbody>
                @forelse($specifications as $specification)
                    <tr>
                        <td><div class="fw-semibold">{{ $specification->group }} / {{ $specification->key }}</div><small class="text-muted">{{ $specification->slug }}</small></td>
                        <td>{{ $specification->type }}</td><td>{{ $specification->unit ?: '—' }}</td><td>{{ $specification->mobiles_count }}</td>
                        <td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.specifications.edit', $specification->slug) }}">Edit</a>
                            <form action="{{ route('admin.specifications.destroy', $specification) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this specification and its saved mobile values?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
                        </td>
                    </tr>
                @empty<tr><td colspan="5" class="text-muted">No specifications yet.</td></tr>@endforelse
                </tbody>
            </table>
        </div>
    </section>
    <section class="h-fit rounded-xl border bg-white p-5 shadow-sm">
        <h2 class="mb-3 text-lg font-semibold">Add specification</h2>
        <form action="{{ route('admin.specifications.store') }}" method="POST" class="space-y-3">@csrf
            <label class="form-label">Group<input class="form-control" name="group" value="{{ old('group') }}" placeholder="Display" required></label>
            <label class="form-label">Key<input class="form-control" name="key" value="{{ old('key') }}" placeholder="Refresh rate" required></label>
            <label class="form-label">Type<select class="form-select" name="type" required>@foreach(['Text', 'Number', 'Boolean'] as $type)<option value="{{ $type }}" @selected(old('type', 'Text') === $type)>{{ $type }}</option>@endforeach</select></label>
            <label class="form-label">Unit (optional)<input class="form-control" name="unit" value="{{ old('unit') }}" placeholder="Hz"></label>
            <label class="form-label">Sort order<input class="form-control" type="number" min="0" max="65535" name="sort_order" value="{{ old('sort_order', 0) }}"></label>
            <button class="btn btn-dark w-100">Add specification</button>
        </form>
    </section>
</div>
@endsection
