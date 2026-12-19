@extends('admin.layout.app')
@section('content')
<form action="{{ route('admin.brands.update', $brand) }}" method="POST" enctype="multipart/form-data" class="mx-auto max-w-3xl space-y-5 rounded-2xl border bg-white p-6">@csrf @method('PUT')
    <div class="flex items-center justify-between"><div><h1 class="text-2xl font-bold">Edit Brand</h1><p class="text-sm text-zinc-500">{{ $brand->name }}</p></div><button class="btn btn-dark">Save changes</button></div>
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <label class="form-label">Brand name<input name="name" value="{{ old('name', $brand->name) }}" class="form-control" required></label>
    <label class="form-label">Slug<input name="slug" value="{{ old('slug', $brand->slug) }}" class="form-control"></label>
    <div class="grid gap-4 sm:grid-cols-2"><label class="form-label">Country<input name="country" value="{{ old('country', $brand->country) }}" class="form-control"></label><label class="form-label">Founded year<input name="founded_year" type="number" value="{{ old('founded_year', $brand->founded_year) }}" class="form-control"></label></div>
    <label class="form-label">Description<textarea name="description" rows="4" class="form-control">{{ old('description', $brand->description) }}</textarea></label>
    @if($brand->image_url)<img src="{{ $brand->image_url }}" alt="Current {{ $brand->name }} image" class="mb-2 h-20 w-20 rounded object-cover">@endif
    <label class="form-label">Replace image<input name="image" type="file" accept="image/*" class="form-control"></label>
    <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $brand->is_active))> Active and visible publicly</label>
    <a href="{{ route('admin.brands') }}" class="btn btn-outline-secondary">Cancel</a>
</form>
@endsection
