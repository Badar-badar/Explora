@extends('admin.layout.app')

@section('content')
<div class="space-y-5">
    <div>
        <h1 class="text-2xl font-semibold">Review moderation</h1>
        <p class="text-sm text-muted-foreground">Search by reviewer, phone, or review text, then filter by moderation status.</p>
    </div>
    @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif

    <div class="grid gap-3 sm:grid-cols-3">
        @foreach(['Pending', 'Active', 'Blocked'] as $status)
            <a href="{{ route('admin.comments', array_filter(['status' => $status, 'q' => $filters['q']])) }}" class="rounded-xl border bg-white p-4 text-decoration-none text-body shadow-sm {{ $filters['status'] === $status ? 'border-primary' : '' }}">
                <div class="text-sm text-muted">{{ $status }} reviews</div><div class="text-2xl fw-semibold">{{ $statusCounts[$status] }}</div>
            </a>
        @endforeach
    </div>

    <section class="rounded-xl border bg-white p-4 shadow-sm">
        <form action="{{ route('admin.comments') }}" method="GET" class="mb-4 grid gap-2 sm:grid-cols-[1fr_220px_auto_auto]">
            <input class="form-control" type="search" name="q" value="{{ $filters['q'] }}" maxlength="120" placeholder="Reviewer, phone, or review text">
            <select class="form-select" name="status">
                <option value="">All statuses</option>
                @foreach(['Pending', 'Active', 'Blocked'] as $status)<option value="{{ $status }}" @selected($filters['status'] === $status)>{{ $status }}</option>@endforeach
            </select>
            <button class="btn btn-dark">Filter</button>
            @if($filters['status'] !== '' || $filters['q'] !== '')<a href="{{ route('admin.comments') }}" class="btn btn-outline-secondary">Clear</a>@endif
        </form>

        @if(auth()->user()?->role === 'Admin')
            <form id="bulk-review-form" action="{{ route('admin.comments.bulk') }}" method="POST" class="mb-4 flex flex-wrap items-center gap-2" onsubmit="return confirm('Apply this action to the selected reviews?')">
                @csrf
                <input type="hidden" name="status" value="{{ $filters['status'] }}">
                <input type="hidden" name="q" value="{{ $filters['q'] }}">
                <label class="sr-only" for="bulk-review-action">Bulk action</label>
                <select id="bulk-review-action" name="action" class="form-select w-auto" required>
                    <option value="">Choose bulk action</option>
                    <option value="approve">Approve selected</option>
                    <option value="reject">Reject selected</option>
                    <option value="delete">Delete selected</option>
                </select>
                <button id="bulk-review-submit" class="btn btn-outline-primary" disabled>Apply to selected</button>
                <span class="text-sm text-muted">Up to 100 reviews per action</span>
            </form>
        @endif

        <div class="overflow-x-auto">
            <table class="table align-middle">
                <thead><tr>@if(auth()->user()?->role === 'Admin')<th><input id="select-all-reviews" type="checkbox" aria-label="Select all reviews on this page"></th>@endif<th>Reviewer</th><th>Device</th><th>Review</th><th>Rating</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                @forelse($comments as $comment)
                    @php $statusClass = ['Pending' => 'text-bg-warning', 'Active' => 'text-bg-success', 'Blocked' => 'text-bg-danger'][$comment->status] ?? 'text-bg-secondary'; @endphp
                    <tr>
                        @if(auth()->user()?->role === 'Admin')<td><input class="review-select" form="bulk-review-form" type="checkbox" name="comment_ids[]" value="{{ $comment->id }}" aria-label="Select review by {{ $comment->name ?: $comment->user?->name ?: 'Guest' }}"></td>@endif
                        <td>{{ $comment->name ?: $comment->user?->name ?: 'Guest' }}<br><small class="text-muted">{{ $comment->email }}</small></td>
                        <td>{{ $comment->mobile?->brand?->name ?? 'Unknown brand' }} {{ $comment->mobile?->model ?? 'Unknown phone' }}</td>
                        <td class="text-break">{{ $comment->body }}</td><td>{{ $comment->rating ?? '—' }}/5</td>
                        <td><span class="badge {{ $statusClass }}">{{ $comment->status }}</span></td>
                        <td class="text-nowrap">
                            @if($comment->status !== 'Active')<form class="d-inline" method="POST" action="{{ route('admin.comments.approve', $comment) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-success">Approve</button></form>@endif
                            @if($comment->status !== 'Blocked')<form class="d-inline" method="POST" action="{{ route('admin.comments.reject', $comment) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-secondary">Reject</button></form>@endif
                            <form class="d-inline" method="POST" action="{{ route('admin.comments.destroy', $comment) }}" onsubmit="return confirm('Delete this review?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ auth()->user()?->role === 'Admin' ? 7 : 6 }}" class="py-4 text-center text-muted">No reviews match these filters.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $comments->links() }}
    </section>
</div>
@if(auth()->user()?->role === 'Admin')
<script>
    (() => {
        const checkboxes = [...document.querySelectorAll('.review-select')];
        const selectAll = document.getElementById('select-all-reviews');
        const submit = document.getElementById('bulk-review-submit');
        const refresh = () => { submit.disabled = !checkboxes.some((checkbox) => checkbox.checked); };

        checkboxes.forEach((checkbox) => checkbox.addEventListener('change', refresh));
        selectAll?.addEventListener('change', () => {
            checkboxes.forEach((checkbox) => { checkbox.checked = selectAll.checked; });
            refresh();
        });
        refresh();
    })();
</script>
@endif
@endsection


