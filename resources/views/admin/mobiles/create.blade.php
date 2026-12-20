@extends('admin.layout.app')
@section('content')
<form action="{{ route('admin.mobiles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5 rounded-2xl border bg-white p-6">@csrf
    <h1 class="text-2xl font-bold">Add Mobile</h1>@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    @include('admin.mobiles.form-fields', ['mobile' => null])
    <input type="hidden" name="is_published" value="0"><label class="flex gap-2"><input type="checkbox" name="is_published" value="1"> Publish on public site</label><button class="btn btn-dark">Save mobile</button>
</form>
@endsection
