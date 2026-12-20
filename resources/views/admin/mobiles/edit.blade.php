@extends('admin.layout.app')
@section('content')
<form action="{{ route('admin.mobiles.update', $mobile) }}" method="POST" enctype="multipart/form-data" class="space-y-5 rounded-2xl border bg-white p-6">@csrf @method('PUT')
    <h1 class="text-2xl font-bold">Edit {{ $mobile->model }}</h1>@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    @include('admin.mobiles.form-fields', ['mobile' => $mobile])
    <input type="hidden" name="is_published" value="0"><label class="flex gap-2"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $mobile->is_published))> Publish on public site</label><button class="btn btn-dark">Save changes</button>
</form>
@endsection
