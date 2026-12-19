@extends('admin.layout.app')

@section('content')
<div class="grid gap-6 lg:grid-cols-[1fr_340px]">
    <section class="rounded-xl border bg-white p-4 shadow-sm">
        <h1 class="mb-4 text-2xl font-semibold">Manage Brands <span class="text-sm text-zinc-500">({{ $brands->count() }})</span></h1>
        @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
        <input id="brand-search" class="form-control mb-4" placeholder="Search brands">
        <div class="overflow-x-auto"><table class="table align-middle"><thead><tr><th>Brand</th><th>Country</th><th>Founded</th><th>Devices</th><th>Rating</th><th></th></tr></thead><tbody>
        @forelse($brands as $brand)
            <tr class="brand-row" data-name="{{ strtolower($brand->name) }}"><td>@if($brand->image_url)<img src="{{ $brand->image_url }}" alt="" width="40" height="40" class="rounded object-fit-cover">@endif {{ $brand->name }}</td><td>{{ $brand->country ?: '—' }}</td><td>{{ $brand->founded_year ?: '—' }}</td><td>{{ $brand->mobiles_count }}</td><td>{{ number_format($brand->mobiles_avg_rating ?? 0, 1) }}</td><td class="text-end"><a href="{{ route('admin.brands.edit', $brand) }}" class="btn btn-sm btn-outline-secondary">Edit</a><form action="{{ route('admin.brands.destroy', $brand) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this brand?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
        @empty<tr><td colspan="6" class="text-center text-muted">No brands yet.</td></tr>@endforelse
        </tbody></table></div>
    </section>
    <section class="h-fit rounded-xl border bg-white p-5 shadow-sm"><h2 class="mb-3 text-lg font-semibold">Add Brand</h2>
        <form action="{{ route('admin.brands.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3">@csrf
            <label class="form-label">Name<input name="name" value="{{ old('name') }}" class="form-control" required maxlength="120"></label>
            <label class="form-label">Slug (optional)<input name="slug" value="{{ old('slug') }}" class="form-control"></label>
            <label class="form-label">Country<input name="country" value="{{ old('country') }}" class="form-control"></label>
            <label class="form-label">Founded year<input name="founded_year" type="number" value="{{ old('founded_year') }}" class="form-control"></label>
            <label class="form-label">Description<textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea></label>
            <label class="form-label">Brand image<input name="image" type="file" accept="image/*" class="form-control"></label>
            <button class="btn btn-dark w-100">Add Brand</button>
        </form>
    </section>
</div>
<script>document.getElementById('brand-search')?.addEventListener('input',e=>{const q=e.target.value.toLowerCase();document.querySelectorAll('.brand-row').forEach(r=>r.hidden=!r.dataset.name.includes(q));});</script>
@endsection
