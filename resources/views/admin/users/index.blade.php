@extends('admin.layout.app')

@section('content')
<div class="space-y-5">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight">Manage Users</h1>
        <p class="text-sm text-muted-foreground">{{ $users->total() }} registered accounts</p>
    </div>
    @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <section class="rounded-xl border bg-white p-4 shadow-sm">
        <form action="{{ route('admin.users') }}" method="GET" class="mb-4 flex max-w-lg gap-2">
            <input type="search" name="q" value="{{ $search }}" maxlength="100" placeholder="Search by name, email, role, or status" class="form-control">
            <button class="btn btn-outline-secondary">Search</button>
            @if($search !== '')<a href="{{ route('admin.users') }}" class="btn btn-link">Clear</a>@endif
        </form>
        <div class="overflow-x-auto">
            <table class="table align-middle">
                <thead><tr><th>User</th><th>Role</th><th>Status</th><th>Joined</th><th>Action</th></tr></thead>
                <tbody>
                @forelse($users as $user)
                    @php
                        $initials = collect(explode(' ', $user->name))->map(fn ($part) => substr($part, 0, 1))->join('');
                        $statusClass = ['Active' => 'text-bg-success', 'Pending' => 'text-bg-warning', 'Blocked' => 'text-bg-danger'][$user->status] ?? 'text-bg-secondary';
                    @endphp
                    <tr>
                        <td><div class="d-flex align-items-center gap-3"><span class="d-inline-grid rounded-circle bg-primary text-white place-items-center" style="width:2.25rem;height:2.25rem">{{ $initials }}</span><div><div class="fw-semibold">{{ $user->name }}</div><small class="text-muted">{{ $user->email }}</small></div></div></td>
                        <td>{{ $user->role }}</td><td><span class="badge {{ $statusClass }}">{{ $user->status }}</span></td>
                        <td>{{ $user->created_at?->format('M j, Y') ?? '—' }}</td>
                        <td><a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary">Edit access</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-4 text-center text-muted">{{ $search !== '' ? 'No users match your search.' : 'No users are registered yet.' }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $users->links() }}
    </section>
</div>
@endsection
