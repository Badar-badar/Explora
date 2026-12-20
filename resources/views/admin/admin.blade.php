@extends('admin.layout.app')

@section('content')
<div class="space-y-6">
    <header>
        <h1 class="text-2xl font-semibold">Dashboard</h1>
        <p class="text-sm text-muted-foreground">Current catalog and editorial activity.</p>
    </header>

    <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
        @foreach([
            ['Published phones', $counts['published_mobiles'], route('admin.mobiles')],
            ['All phones', $counts['mobiles'], route('admin.mobiles')],
            ['Active brands', $counts['active_brands'], route('admin.brands')],
            ['Pending reviews', $counts['pending_reviews'], route('admin.comments', ['status' => 'Pending'])],
            ['Published guides', $counts['published_articles'], route('admin.blogs')],
            ['Active AI prompts', $counts['active_prompts'], route('admin.prompts')],
        ] as [$label, $count, $url])
            <a href="{{ $url }}" class="rounded-xl border bg-white p-4 text-decoration-none text-body shadow-sm transition hover:shadow-md">
                <div class="text-sm text-muted">{{ $label }}</div>
                <div class="mt-1 text-2xl fw-semibold">{{ number_format($count) }}</div>
            </a>
        @endforeach
    </section>

    <div class="grid gap-5 xl:grid-cols-2">
        <section class="rounded-xl border bg-white p-4 shadow-sm">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="h5 mb-0">Recent phones</h2>
                <a href="{{ route('admin.mobiles') }}" class="text-sm">Manage phones</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Phone</th><th>Brand</th><th>Price</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($recentMobiles as $mobile)
                        <tr>
                            <td><a href="{{ route('admin.mobiles.edit', $mobile) }}">{{ $mobile->model }}</a></td>
                            <td>{{ $mobile->brand?->name ?? 'Unknown' }}</td>
                            <td>{{ $mobile->currency }} {{ number_format($mobile->price) }}</td>
                            <td><span class="badge {{ $mobile->is_published ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $mobile->is_published ? 'Published' : 'Draft' }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-4 text-center text-muted">No phones have been added yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-xl border bg-white p-4 shadow-sm">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="h5 mb-0">Phones by brand</h2>
                <a href="{{ route('admin.brands') }}" class="text-sm">Manage brands</a>
            </div>
            @php($maxBrandCount = max(1, (int) $brands->max('mobiles_count')))
            <div class="space-y-3">
                @forelse($brands as $brand)
                    <div class="grid grid-cols-[minmax(5rem,8rem)_1fr_2rem] items-center gap-3 text-sm">
                        <span class="truncate">{{ $brand->name }}</span>
                        <div class="h-2 overflow-hidden rounded bg-light"><div class="h-full rounded bg-primary" style="width: {{ ($brand->mobiles_count / $maxBrandCount) * 100 }}%"></div></div>
                        <span class="text-end text-muted">{{ $brand->mobiles_count }}</span>
                    </div>
                @empty
                    <p class="py-4 text-center text-muted">No published phones to summarize yet.</p>
                @endforelse
            </div>
        </section>

        <section class="rounded-xl border bg-white p-4 shadow-sm">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="h5 mb-0">Recent reviews</h2>
                <a href="{{ route('admin.comments') }}" class="text-sm">Moderate reviews</a>
            </div>
            <div class="space-y-3">
                @forelse($recentReviews as $review)
                    <article class="border-bottom pb-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <strong>{{ $review->name ?: $review->user?->name ?: 'Guest' }}</strong>
                            <span class="badge {{ ['Pending' => 'text-bg-warning', 'Active' => 'text-bg-success', 'Blocked' => 'text-bg-danger'][$review->status] ?? 'text-bg-secondary' }}">{{ $review->status }}</span>
                        </div>
                        <div class="text-xs text-muted">{{ $review->mobile?->brand?->name }} {{ $review->mobile?->model ?? 'Phone removed' }} · {{ $review->rating ?? '—' }}/5</div>
                        <p class="mb-0 mt-1 text-sm">{{ \Illuminate\Support\Str::limit($review->body, 140) }}</p>
                    </article>
                @empty
                    <p class="py-4 text-center text-muted">No reviews have been submitted yet.</p>
                @endforelse
            </div>
        </section>

        <section class="rounded-xl border bg-white p-4 shadow-sm">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="h5 mb-0">Recent guides</h2>
                <a href="{{ route('admin.blogs') }}" class="text-sm">Manage guides</a>
            </div>
            <div class="space-y-3">
                @forelse($recentArticles as $article)
                    <article class="flex items-start justify-between gap-3 border-bottom pb-3">
                        <div class="min-w-0">
                            <a class="fw-semibold" href="{{ route('admin.blogs.edit', $article->slug) }}">{{ $article->title }}</a>
                            <div class="text-xs text-muted">{{ $article->category }} · {{ $article->author?->name ?? 'Editorial Team' }}</div>
                        </div>
                        <span class="badge {{ $article->status === 'Active' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $article->status }}</span>
                    </article>
                @empty
                    <p class="py-4 text-center text-muted">No guides have been created yet.</p>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
