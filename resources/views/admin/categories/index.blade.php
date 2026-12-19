@extends('admin.layout.app')
@section('content')
<div class="grid gap-6 lg:grid-cols-[1fr_340px]">
    <section class="rounded-xl border bg-white p-5 shadow-sm"><h1 class="mb-4 text-2xl font-semibold">Manage Categories ({{ $categories->count() }})</h1>
        @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
        <div class="overflow-x-auto"><table class="table align-middle"><thead><tr><th>Name / slug</th><th>Icon class</th><th>Mobiles</th><th>Active</th><th>Actions</th></tr></thead><tbody>
        @forelse($categories as $category)<tr><td><input form="category-{{ $category->id }}" class="form-control mb-1" name="name" value="{{ $category->name }}" required><input form="category-{{ $category->id }}" class="form-control" name="slug" value="{{ $category->slug }}"></td><td><input form="category-{{ $category->id }}" class="form-control" name="icon" value="{{ $category->icon }}" placeholder="bi-camera"></td><td>{{ $category->mobiles_count }}</td><td><input form="category-{{ $category->id }}" type="checkbox" name="is_active" value="1" @checked($category->is_active)></td><td><form id="category-{{ $category->id }}" action="{{ route('admin.categories.update', $category) }}" method="POST">@csrf @method('PUT')<button class="btn btn-sm btn-outline-primary">Save</button></form> <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete category?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>@empty<tr><td colspan="5" class="text-muted">No categories yet.</td></tr>@endforelse
        </tbody></table></div>
    </section>
    <section class="h-fit rounded-xl border bg-white p-5 shadow-sm"><h2 class="mb-3 text-lg font-semibold">Add Category</h2><form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-3">@csrf<label class="form-label">Name<input class="form-control" name="name" required></label><label class="form-label">Slug (optional)<input class="form-control" name="slug"></label><label class="form-label">Bootstrap icon class<input class="form-control" name="icon" placeholder="bi-camera"></label><button class="btn btn-dark w-100">Add Category</button></form></section>
</div>
@endsection
