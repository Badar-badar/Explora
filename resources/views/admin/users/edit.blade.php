@extends('admin.layout.app')

@section('content')
<form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-6">
    @csrf @method('PUT')
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary">Back</a>
        <div><h1 class="text-2xl font-bold tracking-tight">Edit User Access</h1><p class="text-sm text-muted-foreground">{{ $user->name }} · {{ $user->email }}</p></div>
        <button type="submit" class="btn btn-dark ms-auto">Save Changes</button>
    </div>
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
    <section class="rounded-xl border bg-white p-6 shadow-sm">
        <div class="grid gap-4 sm:grid-cols-2">
            <label class="form-label">Name<input class="form-control" value="{{ $user->name }}" readonly></label>
            <label class="form-label">Email<input class="form-control" value="{{ $user->email }}" readonly></label>
            <label class="form-label">Role<select name="role" class="form-select" required>@foreach(['Admin', 'Editor', 'User'] as $role)<option value="{{ $role }}" @selected(old('role', $user->role) === $role)>{{ $role }}</option>@endforeach</select></label>
            <label class="form-label">Status<select name="status" class="form-select" required>@foreach(['Active', 'Pending', 'Blocked'] as $status)<option value="{{ $status }}" @selected(old('status', $user->status) === $status)>{{ $status }}</option>@endforeach</select></label>
            <div class="form-text sm:col-span-2">Joined {{ $user->created_at?->format('M j, Y') ?? 'unknown' }}. Name, email, and password are not changed from this access management form.</div>
        </div>
    </section>
    <div class="flex justify-end gap-2"><a href="{{ route('admin.users') }}" class="btn btn-outline-secondary">Cancel</a><button type="submit" class="btn btn-dark">Save Changes</button></div>
</form>
@endsection
