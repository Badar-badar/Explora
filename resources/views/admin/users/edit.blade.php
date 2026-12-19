@extends('admin.layout.app')

@section('content')
    <form action="{{ route('admin.users') }}" method="GET" onsubmit="alert('{{ $user['name'] }} updated (mock)'); window.location.href='{{ route('admin.users') }}'; return false;" class="space-y-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.users') }}" class="inline-flex h-9 w-9 items-center justify-center rounded-xl hover:bg-zinc-100 transition text-zinc-600 border border-zinc-200 bg-white">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-zinc-900">Edit User</h1>
                <p class="text-sm text-zinc-500">{{ $user['name'] }}</p>
            </div>
            <div class="ml-auto">
                <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-semibold text-white bg-zinc-900 hover:bg-zinc-800 shadow-sm transition border-0">
                    <i data-lucide="save" class="h-4 w-4"></i> Save Changes
                </button>
            </div>
        </div>

        <div class="rounded-2xl border border-zinc-100 bg-white p-6 shadow-sm">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Name</label>
                    <input type="text" value="{{ $user['name'] }}" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Email</label>
                    <input type="email" value="{{ $user['email'] }}" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Role</label>
                    <select class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                        @foreach(['Admin', 'Editor', 'User'] as $role)
                            <option value="{{ $role }}" {{ $user['role'] === $role ? 'selected' : '' }}>{{ $role }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Status</label>
                    <select class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                        @foreach(['Active', 'Pending', 'Blocked'] as $status)
                            <option value="{{ $status }}" {{ $user['status'] === $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Joined</label>
                    <input type="date" value="{{ $user['joined'] }}" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                </div>
            </div>
        </div>
    </form>
@endsection
