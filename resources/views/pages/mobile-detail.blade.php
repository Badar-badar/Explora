@extends('layouts.app')

@php
    $productSchema = [
        '@context' => 'https://schema.org', '@type' => 'Product',
        'name' => $phone['brand'] . ' ' . $phone['model'],
        'image' => $phone['gallery'], 'description' => $metaDescription,
        'brand' => ['@type' => 'Brand', 'name' => $phone['brand']],
        'model' => $phone['model'], 'url' => route('mobiles.show', $phone['slug']),
    ];
    if (count($phone['reviews'])) {
        $productSchema['aggregateRating'] = [
            '@type' => 'AggregateRating',
            'ratingValue' => round(collect($phone['reviews'])->avg('rating'), 1),
            'reviewCount' => count($phone['reviews']), 'bestRating' => 5, 'worstRating' => 1,
        ];
    }
    $structuredData = $productSchema;
    $rupees = fn ($amount) => 'PKR ' . number_format($amount);
    $keySpecs = [
        ['bi-cpu', 'Processor', $phone['processor']],
        ['bi-device-hdd', 'RAM / Storage', "{$phone['ram']}GB / {$phone['storage']}GB"],
        ['bi-battery-full', 'Battery', "{$phone['battery']} mAh"],
        ['bi-camera', 'Camera', $phone['rearCamera']],
        ['bi-phone', 'Display', number_format($phone['displaySize'], 1) . '" ' . $phone['displayType']],
        ['bi-lightning-charge', 'Charging', "{$phone['charging']}W"],
    ];
    $specRows = [
        ['Brand', $phone['brand']], ['Model', $phone['model']], ['Release', $phone['releaseDate']],
        ['OS', $phone['os']], ['Processor', $phone['processor']], ['GPU', $phone['gpu']],
        ['Display', number_format($phone['displaySize'], 1) . '" ' . $phone['displayType'] . ', ' . $phone['refreshRate'] . 'Hz'],
        ['Resolution', $phone['resolution']], ['RAM', "{$phone['ram']}GB"], ['Storage', "{$phone['storage']}GB"],
        ['Rear Camera', $phone['rearCamera']], ['Front Camera', $phone['frontCamera']],
        ['Battery', "{$phone['battery']} mAh"], ['Charging', "{$phone['charging']}W"],
        ['Network', $phone['network']], ['SIM', $phone['simType']], ['Build', $phone['build']],
        ['Weight', "{$phone['weight']}g"], ['Colors', implode(', ', $phone['colors'])], ['Warranty', $phone['warranty']],
    ];
@endphp

@section('content')
<section class="container-page py-6 mobile-detail-page">
    <div class="breadcrumb-line">
        <a href="{{ route('home') }}">Home</a> /
        <a href="{{ route('mobiles') }}">Mobiles</a> /
        <span>{{ $phone['brand'] }}</span> /
        <strong>{{ $phone['model'] }}</strong>
    </div>

    <div class="detail-layout">
        <div>
            <div class="detail-gallery-main">
                <img src="{{ $phone['gallery'][0] }}" alt="{{ $phone['brand'] }} {{ $phone['model'] }}">
            </div>
            <div class="detail-thumbs">
                @foreach ($phone['gallery'] as $index => $image)
                    <button class="{{ $index === 0 ? 'active' : '' }}" type="button">
                        <img src="{{ $image }}" alt="">
                    </button>
                @endforeach
            </div>
        </div>

        <div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="badge-ui secondary">{{ $phone['brand'] }}</span>
                <span class="badge-ui">{{ $phone['status'] }}</span>
                @foreach ($phone['tags'] as $tag)
                    <span class="badge-ui outline">{{ $tag }}</span>
                @endforeach
            </div>

            <h1 class="detail-title">{{ $phone['brand'] }} {{ $phone['model'] }}</h1>
            <div class="d-flex align-items-center gap-3 mt-2">
                <div class="rating-line">
                    @for ($i = 1; $i <= 5; $i++)
                        <i class="bi bi-star-fill"></i>
                    @endfor
                    <small>{{ number_format($phone['rating'], 1) }}</small>
                </div>
                <span class="text-xs text-muted">Popularity {{ $phone['popularity'] }}%</span>
            </div>

            <div class="detail-price-row">
                <div class="detail-price">{{ $rupees($phone['price']) }}</div>
                <div class="text-sm text-muted text-decoration-line-through">{{ $rupees($phone['oldPrice']) }}</div>
            </div>

            <div class="d-flex gap-2 flex-wrap mt-4">
                <a href="{{ route('compare') }}?phones[]={{ urlencode($phone['slug']) }}" class="btn btn-explora rounded-pill">
                    <i class="bi bi-arrow-left-right"></i> Add to compare
                </a>
                @if($siteSettings['enable_ai'] ?? true)<a href="{{ route('ai') }}" class="btn btn-explora-outline rounded-pill"><i class="bi bi-stars"></i> Ask AI</a>@endif
            </div>

            <div class="key-spec-grid mt-5">
                @foreach ($keySpecs as [$icon, $label, $value])
                    <article class="key-spec-card">
                        <div><i class="bi {{ $icon }}"></i>{{ $label }}</div>
                        <strong>{{ $value }}</strong>
                    </article>
                @endforeach
            </div>

            <article class="ai-summary-card mt-5">
                <div class="fw-semibold"><i class="bi bi-stars text-primary"></i> AI Summary</div>
                <p>{{ $phone['aiSummary'] }}</p>
            </article>
        </div>
    </div>

    <div class="mt-10">
        <ul class="nav tabs-list" id="mobileDetailTabs" role="tablist">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#specs" type="button">Full Specifications</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#proscons" type="button">Pros & Cons</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#price" type="button">Price History</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#reviews" type="button">Reviews</button></li>
        </ul>

        <div class="tab-content mt-4">
            <div class="tab-pane fade show active" id="specs">
                <div class="spec-table-wrap">
                    <table class="table mb-0 align-middle">
                        <tbody>
                            @foreach (array_merge($specRows, collect($phone['specs'])->map(fn ($value, $key) => [$key, $value])->values()->all()) as [$label, $value])
                                <tr>
                                    <th>{{ $label }}</th>
                                    <td>{{ $value }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade" id="proscons">
                <div class="row g-4">
                    <div class="col-md-6">
                        <article class="pros-card">
                            <h2><i class="bi bi-hand-thumbs-up"></i> Pros</h2>
                            <ul>
                                @foreach ($phone['pros'] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </article>
                    </div>
                    <div class="col-md-6">
                        <article class="pros-card cons">
                            <h2><i class="bi bi-hand-thumbs-down"></i> Cons</h2>
                            <ul>
                                @foreach ($phone['cons'] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </article>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="price">
                <div class="empty-state">
                    Price history tracking coming soon. Current price {{ $rupees($phone['price']) }}.
                </div>
            </div>

            <div class="tab-pane fade" id="reviews">
                <div class="comments-section">
                    <h2>User Reviews ({{ count($phone['reviews']) }})</h2>
                    @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
                    <form class="review-form-card" method="POST" action="{{ route('mobiles.reviews.store', $phone['slug']) }}">@csrf
                        <input class="form-control" name="name" value="{{ old('name') }}" placeholder="Your name" required maxlength="120">
                        <input class="form-control mt-2" name="email" type="email" value="{{ old('email') }}" placeholder="Email (optional)">
                        <label class="d-block mt-3">Rating<select class="form-select" name="rating" required><option value="">Choose a rating</option>@for($rating=5;$rating>=1;$rating--)<option value="{{ $rating }}" @selected(old('rating')==$rating)>{{ $rating }} / 5</option>@endfor</select></label>
                        <textarea class="form-control mt-3" name="body" rows="4" placeholder="Share your experience..." required>{{ old('body') }}</textarea>
                        <button class="btn btn-explora mt-3" type="submit">Post Review</button>
                    </form>

                    @forelse ($phone['reviews'] as $review)
                        <article class="comment-card">
                            <div class="d-flex justify-content-between gap-3">
                                <div>
                                    <div class="fw-semibold">{{ $review['name'] }}</div>
                                    <div class="rating-line">
                                        @for ($i = 1; $i <= $review['rating']; $i++)
                                            <i class="bi bi-star-fill"></i>
                                        @endfor
                                    </div>
                                </div>
                                <span class="text-xs text-muted">{{ $review['date'] }}</span>
                            </div>
                            <p>{{ $review['text'] }}</p>
                        </article>
                    @empty<p>No approved reviews yet. Be the first to share your experience.</p>@endforelse
                </div>
            </div>
        </div>
    </div>

    <section class="mt-12">
        <h2 class="h4 fw-semibold mb-4">Similar mobiles</h2>
        <div class="row g-4">
            @foreach ($similar as $item)
                <div class="col-6 col-md-3">
                    <article class="catalog-card">
                        <a href="{{ route('mobiles.show', $item['slug']) }}" class="catalog-image">
                            <img src="{{ $item['image'] }}" alt="{{ $item['brand'] }} {{ $item['model'] }}">
                            <span class="badge-ui">{{ $item['status'] }}</span>
                        </a>
                        <div class="p-3">
                            <div class="text-xs text-muted">{{ $item['brand'] }}</div>
                            <a href="{{ route('mobiles.show', $item['slug']) }}" class="catalog-title">{{ $item['model'] }}</a>
                            <strong class="text-primary text-sm d-block mt-2">{{ $rupees($item['price']) }}</strong>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </section>
</section>
@endsection
