@extends('admin.layout.app')
@section('content')
<form action="{{ route('admin.blogs.update', $blog->slug) }}" method="POST" enctype="multipart/form-data" class="mx-auto max-w-4xl space-y-5 rounded-2xl border bg-white p-6">@csrf @method('PUT')
    <div class="flex items-center justify-between"><div><h1 class="text-2xl font-bold">Edit Article</h1><p class="text-sm text-zinc-500">{{ $blog->title }}</p></div><button class="btn btn-dark">Save changes</button></div>
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    @include('admin.blogs.form-fields', ['blog' => $blog])
</form>
@endsection
