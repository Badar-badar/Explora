@extends('admin.layout.app')
@section('content')
<div class="rounded-xl border bg-white p-5 shadow-sm"><div class="mb-4 flex items-center justify-between"><div><h1 class="text-2xl font-semibold">Manage Mobiles</h1><p class="text-sm text-muted-foreground">{{ $mobiles->count() }} devices</p></div><a href="{{ route('admin.mobiles.create') }}" class="btn btn-dark">Add mobile</a></div>
    @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
    <div class="overflow-x-auto"><table class="table align-middle"><thead><tr><th>Device</th><th>Processor</th><th>RAM / Storage</th><th>Price</th><th>Status</th><th>Published</th><th></th></tr></thead><tbody>
    @forelse($mobiles as $mobile)<tr><td><strong>{{ $mobile->brand->name }}</strong><br>{{ $mobile->model }}</td><td>{{ $mobile->processor }}</td><td>{{ $mobile->ram_gb }} / {{ $mobile->storage_gb }} GB</td><td>PKR {{ number_format($mobile->price) }}</td><td>{{ $mobile->status }}</td><td>{{ $mobile->is_published ? 'Yes' : 'Draft' }}</td><td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.mobiles.edit', $mobile) }}">Edit</a><form action="{{ route('admin.mobiles.destroy', $mobile) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this phone?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>@empty<tr><td colspan="7" class="text-muted">No phones yet. Run the database seeder to import the sample catalog.</td></tr>@endforelse
    </tbody></table></div>
</div>
@endsection
