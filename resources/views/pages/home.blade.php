@extends('layouts.app')

@php
    $phones = collect($phones ?? []);
    $latest = $phones->where('status', 'Latest')->take(4);
    $popular = $phones->whereIn('status', ['Popular', 'Latest'])->sortByDesc('popularity')->take(4);
    $budgetRange = $siteSettings['price_ranges']['under-50000'] ?? null;
    $budget = $budgetRange
        ? $phones->reject(fn ($phone) => $phone['status'] === 'Upcoming')->filter(fn ($phone) => ($budgetRange['min'] === null || $phone['price'] >= $budgetRange['min']) && ($budgetRange['max'] === null || $phone['price'] < $budgetRange['max']))->take(4)
        : collect();
    $upcoming = $phones->where('status', 'Upcoming')->take(4);
    $showcase = $phones->take(6);
    $editorPick = $phones->first();
    $comparisons = $phones->values()->chunk(2)->filter(fn ($pair) => $pair->count() === 2)->map(fn ($pair) => $pair->values()->all())->take(4);
    $brands = $brands ?? [];

    $categories = collect($categories ?? []);
    $blogs = $blogs ?? collect();

    $popularSearches = $siteSettings['popular_searches'] ?? [];
    $testimonials = $siteSettings['testimonials'] ?? [];
    $homeCopy = $siteSettings['homepage_copy'];
    $homePrompts = $homePrompts ?? collect();
    $approvedReviews = $phones->flatMap(fn ($phone) => $phone['reviews'] ?? []);
    $approvedReviewCount = $approvedReviews->count();
    $averageReviewRating = $approvedReviewCount ? $approvedReviews->avg('rating') : null;

    $rupees = fn ($amount) => 'Rs ' . number_format($amount);
@endphp

@section('content')
<section class="home-hero position-relative overflow-hidden">
    <div class="hero-grid"></div>
    <div class="container-page pt-16 pb-20">
        <div class="row align-items-center g-5">
            <div class="{{ ($siteSettings['enable_ai'] ?? true) ? 'col-lg-7' : 'col-lg-12' }}">
                <span class="badge-soft mb-4">
                    <span class="pulse-dot"></span>
                    <i class="bi bi-stars"></i>
                    {{ ($siteSettings['enable_ai'] ?? true) ? 'AI-powered mobile discovery' : 'Mobile discovery' }}
                </span>
                <h1 class="font-display hero-title fw-bold mb-4">{{ $homeCopy['hero_title'] }}</h1>
                <p class="hero-copy text-muted mb-4">
                    {{ $siteSettings['site_name'] ?? 'Explora' }} {{ $homeCopy['hero_description'] }}
                </p>

                <form class="hero-search position-relative" action="{{ route('mobiles') }}" method="get">
                    <i class="bi bi-search"></i>
                    <input name="q" class="form-control" type="search" placeholder="Try iPhone 15, Galaxy S24, or Pixel 8 Pro">
                    <button class="btn btn-explora rounded-pill" type="submit">
                        Search <i class="bi bi-arrow-right"></i>
                    </button>
                </form>

                @if(count($popularSearches))
                    <div class="mt-3 d-flex flex-wrap gap-2 align-items-center text-xs text-muted">
                        <strong class="text-dark">Popular:</strong>
                        @foreach ($popularSearches as $term)
                            <a href="{{ route('mobiles') }}?q={{ urlencode($term) }}" class="quick-chip">{{ $term }}</a>
                        @endforeach
                    </div>
                @endif

                <div class="mt-4 d-flex flex-wrap align-items-center gap-4 text-sm">
                    <div class="d-flex align-items-center gap-2">
                        <span class="text-muted"><strong class="text-dark">{{ number_format($approvedReviewCount) }}</strong> approved reviews</span>
                    </div>
                    <span class="vr small-vr"></span>
                    <div class="d-flex align-items-center gap-1">
                        <i class="bi bi-star-fill text-accent"></i>
                        <strong>{{ $averageReviewRating ? number_format($averageReviewRating, 1) : '—' }}</strong>
                        <span class="text-muted">{{ $approvedReviewCount ? '/ 5 average review rating' : 'no ratings yet' }}</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                @if($siteSettings['enable_ai'] ?? true)
                <div class="ai-card text-white">
                    <div class="ai-glow ai-glow-top"></div>
                    <div class="ai-glow ai-glow-bottom"></div>
                    <div class="position-relative">
                        <div class="d-flex align-items-center gap-2 fw-semibold mb-3">
                            <span class="icon-glass"><i class="bi bi-stars"></i></span>
                            Ask Explora AI
                        </div>
                        <p class="text-white-70 text-sm mb-4">Describe what you need: budget, use case, must-haves. Get personalized picks.</p>
                        <form class="d-flex gap-2" action="{{ route('ai') }}" method="get">
                            <input name="q" class="form-control input-glass" placeholder="Best camera phone under 100k?">
                            <button class="btn btn-accent" type="submit">Ask</button>
                        </form>
                        <div class="mt-4 d-flex flex-wrap gap-2">
                            @foreach ($homePrompts as $prompt)
                                <a class="prompt-chip" href="{{ route('ai') }}?q={{ urlencode($prompt->text) }}">{{ $prompt->text }}</a>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                @if ($editorPick)
                <article class="editor-card mt-4">
                    <img src="{{ $editorPick['image'] }}" alt="{{ $editorPick['model'] }}">
                    <div class="min-w-0 flex-fill">
                        <div class="mini-kicker">Editor's Pick</div>
                        <h2 class="h6 fw-bold mb-1 text-truncate">{{ $editorPick['brand'] }} {{ $editorPick['model'] }}</h2>
                        <div class="text-xs text-muted d-flex align-items-center gap-2">
                            <i class="bi bi-star-fill text-accent"></i>
                            {{ number_format($editorPick['rating'], 1) }} - {{ $rupees($editorPick['price']) }}
                        </div>
                    </div>
                    <a href="{{ route('mobiles') }}" class="btn btn-ghost rounded-circle"><i class="bi bi-chevron-right"></i></a>
                </article>
                @else
                <article class="editor-card mt-4"><div class="p-4"><div class="mini-kicker">Editor's Pick</div><p class="mb-0">Add a phone to the catalog to feature it here.</p></div></article>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="container-page stats-lift">
    <div class="stat-card">
        @foreach ([[$homeCopy['stats_catalog_label'], count($phones)], [$homeCopy['stats_brands_label'], count($brands)], ...(($siteSettings['enable_ai'] ?? true) ? [[$homeCopy['stats_ai_label'], $homePrompts->count()]] : []), [$homeCopy['stats_guides_label'], count($blogs)]] as $stat)
            <div class="stat-item">
                <div class="stat-value text-gradient-brand">{{ $stat[1] }}</div>
                <div class="stat-label">{{ $stat[0] }}</div>
            </div>
        @endforeach
    </div>
</section>

<section class="container-page py-12">
    <div class="section-head">
        <div>
            <div class="section-eyebrow">{{ $homeCopy['use_cases_eyebrow'] }}</div>
            <h2 class="fw-bold">{{ $homeCopy['use_cases_title'] }}</h2>
            <p class="text-muted mb-0">{{ $homeCopy['use_cases_description'] }}</p>
        </div>
    </div>
    <div class="row g-3">
        @foreach ($categories as $category)
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('mobiles') }}?q={{ urlencode($category['label']) }}" class="category-card {{ $category['tint'] }}">
                    <span class="category-icon"><i class="bi {{ $category['icon'] }}"></i></span>
                    <strong>{{ $category['label'] }}</strong>
                    <small>Top picks <i class="bi bi-arrow-right"></i></small>
                </a>
            </div>
        @endforeach
    </div>
</section>

<section class="container-page py-12">
    <div class="section-head">
        <div>
            <div class="section-eyebrow">{{ $homeCopy['brands_eyebrow'] }}</div>
            <h2 class="fw-bold">{{ $homeCopy['brands_title'] }}</h2>
        </div>
        <a href="{{ route('brands') }}" class="btn btn-ghost rounded-pill">All brands <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="brand-grid">
        @foreach ($brands as $brand)
            <a href="{{ route('brands') }}" class="brand-logo-card">
                <span>{{ strtoupper(substr(str_replace(' ', '', $brand), 0, 2)) }}</span>
                <strong>{{ $brand }}</strong>
            </a>
        @endforeach
    </div>
</section>

<section class="container-page py-12">
    <div class="section-head">
        <div>
            <div class="section-eyebrow">{{ $homeCopy['latest_eyebrow'] }}</div>
            <h2 class="fw-bold">{{ $homeCopy['latest_title'] }}</h2>
            <p class="text-muted mb-0">{{ $homeCopy['latest_description'] }}</p>
        </div>
        <a href="{{ route('mobiles') }}" class="btn btn-ghost rounded-pill">Browse all <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
        @foreach ($latest as $phone)
            <div class="col-6 col-md-3">
                <article class="catalog-card">
                    <a href="{{ route('mobiles.show', ['slug' => $phone['slug']]) }}" class="catalog-image">
                        <img src="{{ $phone['image'] }}" alt="{{ $phone['brand'] }} {{ $phone['model'] }}">
                        <span class="badge-ui {{ $phone['status'] === 'Upcoming' ? 'outline' : '' }}">{{ $phone['status'] }}</span>
                    </a>
                    <div class="p-3">
                        <div class="text-xs text-muted">{{ $phone['brand'] }}</div>
                        <a href="{{ route('mobiles.show', ['slug' => $phone['slug']]) }}" class="catalog-title">{{ $phone['model'] }}</a>
                        <div class="rating-line mt-1">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star-fill"></i>
                            @endfor
                            <small>{{ number_format($phone['rating'], 1) }}</small>
                        </div>
                        <div class="catalog-specs mt-2">
                            <span>{{ $phone['ram'] }}GB / {{ $phone['storage'] }}GB</span>
                            <span>{{ $phone['battery'] }} mAh</span>
                            <span>{{ $phone['display'] }}"</span>
                            <span>{{ $phone['network'] }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-end mt-3 gap-2">
                            <span>
                                <strong class="text-primary text-sm">{{ $rupees($phone['price']) }}</strong>
                                <small class="text-muted text-decoration-line-through d-block">{{ $rupees($phone['old']) }}</small>
                            </span>
                            <label class="compare-check">
                                <input type="checkbox">
                                <span>Compare</span>
                            </label>
                        </div>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
</section>

<section class="container-page py-12">
    <div class="row g-4">
        @php
            $features = [
            ['bi-arrow-left-right', $homeCopy['features_compare_title'], $homeCopy['features_compare_description'], route('compare'), 'category-violet'],
            ['bi-graph-up-arrow', $homeCopy['features_guides_title'], $homeCopy['features_guides_description'], route('reviews'), 'category-emerald'],
            ];
            if ($siteSettings['enable_ai'] ?? true) array_splice($features, 1, 0, [[ 'bi-stars', $homeCopy['features_ai_title'], $homeCopy['features_ai_description'], route('ai'), 'category-amber' ]]);
        @endphp
        @foreach ($features as $feature)
            <div class="col-md-4">
                <a href="{{ $feature[3] }}" class="feature-card {{ $feature[4] }}">
                    <span class="category-icon"><i class="bi {{ $feature[0] }}"></i></span>
                    <h3>{{ $feature[1] }}</h3>
                    <p>{{ $feature[2] }}</p>
                    <strong>Learn more <i class="bi bi-arrow-right"></i></strong>
                </a>
            </div>
        @endforeach
    </div>
</section>

<section class="container-page py-12">
    <div class="section-head">
        <div>
            <div class="section-eyebrow">{{ $homeCopy['popular_eyebrow'] }}</div>
            <h2 class="fw-bold">{{ $homeCopy['popular_title'] }}</h2>
        </div>
        <a href="{{ route('mobiles') }}" class="btn btn-ghost rounded-pill">See all <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
        @foreach ($popular as $phone)
            <div class="col-6 col-md-3">
                <article class="catalog-card">
                    <a href="{{ route('mobiles.show', ['slug' => $phone['slug']]) }}" class="catalog-image">
                        <img src="{{ $phone['image'] }}" alt="{{ $phone['brand'] }} {{ $phone['model'] }}">
                        <span class="badge-ui {{ $phone['status'] === 'Upcoming' ? 'outline' : '' }}">{{ $phone['status'] }}</span>
                    </a>
                    <div class="p-3">
                        <div class="text-xs text-muted">{{ $phone['brand'] }}</div>
                        <a href="{{ route('mobiles.show', ['slug' => $phone['slug']]) }}" class="catalog-title">{{ $phone['model'] }}</a>
                        <div class="rating-line mt-1">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star-fill"></i>
                            @endfor
                            <small>{{ number_format($phone['rating'], 1) }}</small>
                        </div>
                        <div class="catalog-specs mt-2">
                            <span>{{ $phone['ram'] }}GB / {{ $phone['storage'] }}GB</span>
                            <span>{{ $phone['battery'] }} mAh</span>
                            <span>{{ $phone['display'] }}"</span>
                            <span>{{ $phone['network'] }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-end mt-3 gap-2">
                            <span>
                                <strong class="text-primary text-sm">{{ $rupees($phone['price']) }}</strong>
                                <small class="text-muted text-decoration-line-through d-block">{{ $rupees($phone['old']) }}</small>
                            </span>
                            <label class="compare-check">
                                <input type="checkbox">
                                <span>Compare</span>
                            </label>
                        </div>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
</section>

@if($budgetRange)
<section class="container-page py-12">
    <div class="section-head">
        <div>
            <div class="section-eyebrow">{{ $homeCopy['budget_eyebrow'] }}</div>
            <h2 class="fw-bold">{{ $budgetRange['label'] }}</h2>
            <p class="text-muted mb-0">{{ $budgetRange['description'] }}</p>
        </div>
        <a href="{{ route('price', 'under-50000') }}" class="btn btn-ghost rounded-pill">All <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
        @foreach ($budget as $phone)
            <div class="col-6 col-md-3">
                <article class="catalog-card">
                    <a href="{{ route('mobiles') }}" class="catalog-image">
                        <img src="{{ $phone['image'] }}" alt="{{ $phone['brand'] }} {{ $phone['model'] }}">
                        <span class="badge-ui {{ $phone['status'] === 'Upcoming' ? 'outline' : '' }}">{{ $phone['status'] }}</span>
                    </a>
                    <div class="p-3">
                        <div class="text-xs text-muted">{{ $phone['brand'] }}</div>
                        <a href="{{ route('mobiles') }}" class="catalog-title">{{ $phone['model'] }}</a>
                        <div class="rating-line mt-1">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star-fill"></i>
                            @endfor
                            <small>{{ number_format($phone['rating'], 1) }}</small>
                        </div>
                        <div class="catalog-specs mt-2">
                            <span>{{ $phone['ram'] }}GB / {{ $phone['storage'] }}GB</span>
                            <span>{{ $phone['battery'] }} mAh</span>
                            <span>{{ $phone['display'] }}"</span>
                            <span>{{ $phone['network'] }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-end mt-3 gap-2">
                            <span>
                                <strong class="text-primary text-sm">{{ $rupees($phone['price']) }}</strong>
                                <small class="text-muted text-decoration-line-through d-block">{{ $rupees($phone['old']) }}</small>
                            </span>
                            <label class="compare-check">
                                <input type="checkbox">
                                <span>Compare</span>
                            </label>
                        </div>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
</section>
@endif

<section class="container-page py-12">
    <div class="section-head">
        <div>
            <div class="section-eyebrow">{{ $homeCopy['comparisons_eyebrow'] }}</div>
            <h2 class="fw-bold">{{ $homeCopy['comparisons_title'] }}</h2>
            <p class="text-muted mb-0">{{ $homeCopy['comparisons_description'] }}</p>
        </div>
        <a href="{{ route('compare') }}" class="btn btn-ghost rounded-pill">Open compare <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
        @foreach ($comparisons as [$left, $right])
            <div class="col-md-6">
                <article class="comparison-card">
                    <div class="comparison-main">
                        @foreach ([$left, $right] as $index => $phone)
                            <a href="{{ route('mobiles.show', ['slug' => $phone['slug']]) }}" class="compare-phone">
                                <img src="{{ $phone['image'] }}" alt="{{ $phone['model'] }}">
                                <small>{{ $phone['brand'] }}</small>
                                <strong>{{ $phone['model'] }}</strong>
                                <span>{{ $rupees($phone['price']) }}</span>
                            </a>
                            @if ($index === 0)
                                <div class="vs-badge">VS</div>
                            @endif
                        @endforeach
                    </div>
                    <div class="comparison-specs">
                        <span><small>RAM</small><strong>{{ $left['ram'] }}GB - {{ $right['ram'] }}GB</strong></span>
                        <span><small>Battery</small><strong>{{ $left['battery'] }} - {{ $right['battery'] }}</strong></span>
                        <span><small>Rating</small><strong>{{ $left['rating'] }} - {{ $right['rating'] }}</strong></span>
                    </div>
                    <a href="{{ route('compare') }}" class="btn btn-explora-outline rounded-pill w-100 mt-3">
                        <i class="bi bi-arrow-left-right"></i> Compare in detail
                    </a>
                </article>
            </div>
        @endforeach
    </div>
</section>

<section class="spotlight-section text-white py-14">
    <div class="container-page">
        <div class="section-head">
            <div>
                <div class="section-eyebrow text-accent">{{ $homeCopy['spotlight_eyebrow'] }}</div>
                <h2 class="fw-bold">{{ $homeCopy['spotlight_title'] }}</h2>
                <p class="text-white-70 mb-0">{{ $homeCopy['spotlight_description'] }}</p>
            </div>
            <a href="{{ route('mobiles') }}" class="btn btn-light-outline rounded-pill">Explore all <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-4">
            @foreach ($showcase as $phone)
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('mobiles.show', ['slug' => $phone['slug']]) }}" class="spotlight-card">
                        <img src="{{ $phone['image'] }}" alt="{{ $phone['model'] }}">
                        <span>
                            <small>{{ $phone['brand'] }}</small>
                            <strong>{{ $phone['model'] }}</strong>
                            <em>{{ $rupees($phone['price']) }}</em>
                        </span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

@if(count($testimonials))
<section class="container-page py-12">
    <div class="section-head">
        <div>
            <div class="section-eyebrow">{{ $homeCopy['testimonials_eyebrow'] }}</div>
            <h2 class="fw-bold">{{ $homeCopy['testimonials_title'] }}</h2>
            <p class="text-muted mb-0">{{ $homeCopy['testimonials_description'] }}</p>
        </div>
    </div>
    <div class="row g-4">
        @foreach ($testimonials as $testimonial)
            <div class="col-md-4">
                <article class="testimonial-card">
                    <i class="bi bi-quote"></i>
                    <p>"{{ $testimonial['quote'] }}"</p>
                    <div class="d-flex align-items-center gap-3">
                        @if(!empty($testimonial['avatar']))<img src="{{ $testimonial['avatar'] }}" alt="{{ $testimonial['name'] }}">@else<span class="testimonial-avatar-fallback">{{ substr($testimonial['name'], 0, 1) }}</span>@endif
                        <span>
                            <strong>{{ $testimonial['name'] }}</strong>
                            @if(!empty($testimonial['role']))<small>{{ $testimonial['role'] }}</small>@endif
                        </span>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
</section>
@endif

@if($siteSettings['show_upcoming'] ?? true)
<section class="container-page py-12">
    <div class="section-head">
        <div>
            <div class="section-eyebrow">{{ $homeCopy['upcoming_eyebrow'] }}</div>
            <h2 class="fw-bold">{{ $homeCopy['upcoming_title'] }}</h2>
            <p class="text-muted mb-0">Devices launching in the next season.</p>
        </div>
        <a href="{{ route('upcoming') }}" class="btn btn-ghost rounded-pill">All upcoming <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
        @foreach ($upcoming as $phone)
            <div class="col-6 col-md-3">
                <article class="catalog-card">
                    <a href="{{ route('mobiles') }}" class="catalog-image">
                        <img src="{{ $phone['image'] }}" alt="{{ $phone['brand'] }} {{ $phone['model'] }}">
                        <span class="badge-ui {{ $phone['status'] === 'Upcoming' ? 'outline' : '' }}">{{ $phone['status'] }}</span>
                    </a>
                    <div class="p-3">
                        <div class="text-xs text-muted">{{ $phone['brand'] }}</div>
                        <a href="{{ route('mobiles') }}" class="catalog-title">{{ $phone['model'] }}</a>
                        <div class="rating-line mt-1">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star-fill"></i>
                            @endfor
                            <small>{{ number_format($phone['rating'], 1) }}</small>
                        </div>
                        <div class="catalog-specs mt-2">
                            <span>{{ $phone['ram'] }}GB / {{ $phone['storage'] }}GB</span>
                            <span>{{ $phone['battery'] }} mAh</span>
                            <span>{{ $phone['display'] }}"</span>
                            <span>{{ $phone['network'] }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-end mt-3 gap-2">
                            <span>
                                <strong class="text-primary text-sm">{{ $rupees($phone['price']) }}</strong>
                                <small class="text-muted text-decoration-line-through d-block">{{ $rupees($phone['old']) }}</small>
                            </span>
                            <label class="compare-check">
                                <input type="checkbox">
                                <span>Compare</span>
                            </label>
                        </div>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
</section>
@endif

<section class="container-page py-12">
    <div class="section-head">
        <div>
            <div class="section-eyebrow">{{ $homeCopy['guides_eyebrow'] }}</div>
            <h2 class="fw-bold">{{ $homeCopy['guides_title'] }}</h2>
        </div>
        <a href="{{ route('reviews') }}" class="btn btn-ghost rounded-pill">All articles <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
        @foreach ($blogs as $blog)
            <div class="col-md-4">
                <a href="{{ route('reviews.show', ['slug' => $blog->slug]) }}" class="blog-card">
                    <img src="{{ $blog->cover_image_url }}" alt="{{ $blog->title }}">
                    <span class="d-block p-4">
                        <span class="badge-ui secondary mb-2">{{ $blog->category }}</span>
                        <strong class="blog-title">{{ $blog->title }}</strong>
                        <span class="text-muted text-sm d-block mt-2">{{ $blog->excerpt }}</span>
                        <small class="text-muted d-block mt-3">{{ $blog->author?->name ?? 'Editorial Team' }} - {{ $blog->published_at?->format('M j, Y') }}</small>
                    </span>
                </a>
            </div>
        @endforeach
    </div>
</section>

<section class="container-page py-16">
    <div class="cta-card">
        <div class="row align-items-center g-5 position-relative">
            <div class="col-md-8">
                <div class="mini-kicker text-accent"><i class="bi bi-trophy"></i> Buying guide</div>
                <h2 class="fw-bold mt-3">{{ $homeCopy['cta_title'] }}</h2>
                <p class="text-white-70 mt-3 mb-4">{{ ($siteSettings['enable_ai'] ?? true) ? "Answer a few quick questions and let {$siteSettings['site_name']}'s AI match you to the perfect device based on your budget, use case, and preferences." : 'Compare detailed specifications and find the device that fits your needs.' }}</p>
                <div class="d-flex flex-wrap gap-3">
                    @if($siteSettings['enable_ai'] ?? true)<a href="{{ route('ai') }}" class="btn btn-accent btn-lg rounded-pill"><i class="bi bi-lightning-charge"></i> Get AI recommendation</a>@endif
                    <a href="{{ route('compare') }}" class="btn btn-light-outline btn-lg rounded-pill"><i class="bi bi-arrow-left-right"></i> Start comparing</a>
                </div>
            </div>
            <div class="col-md-4 d-none d-md-flex justify-content-end">
                <div class="rocket-tile"><i class="bi bi-rocket-takeoff"></i></div>
            </div>
        </div>
    </div>
</section>
@endsection


