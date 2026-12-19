@extends('layouts.app')

@php
    $ranges = [
        'under-30000' => [
            'label' => 'Mobiles Under 30,000',
            'desc' => 'Great picks for tight budgets.',
            'filter' => fn ($price) => $price < 30000,
        ],
        'under-50000' => [
            'label' => 'Mobiles Under 50,000',
            'desc' => 'Solid mid-range devices.',
            'filter' => fn ($price) => $price < 50000,
        ],
        'under-100000' => [
            'label' => 'Mobiles Under 100,000',
            'desc' => 'Premium features without top-tier pricing.',
            'filter' => fn ($price) => $price < 100000,
        ],
        'premium' => [
            'label' => 'Premium Mobiles',
            'desc' => 'Flagship experience, no compromises.',
            'filter' => fn ($price) => $price >= 100000,
        ],
        'best-value' => [
            'label' => 'Best Value Mobiles',
            'desc' => 'Balanced performance and price.',
            'filter' => fn ($price) => $price >= 30000 && $price < 80000,
        ],
    ];

    $config = $ranges[$range] ?? null;
    $mobiles = collect($catalog ?? []);
    $list = $config
        ? $mobiles->filter(fn ($mobile) => $config['filter']($mobile['price']))->values()
        : collect();
    $formatPrice = fn ($amount, $currency = 'PKR') => $currency . ' ' . number_format($amount);
@endphp

@section('content')
@if (! $config)
    <div class="container-page py-20 text-center">
        <h1 class="text-2xl font-semibold">Range not found</h1>
        <a href="{{ route('mobiles') }}" class="btn btn-explora rounded-pill mt-4">Browse mobiles</a>
    </div>
@else
    <style>
        .price-page-card {
            border: 1px solid rgba(34, 30, 55, 0.1);
            border-radius: 0.75rem;
            background: #fff;
            box-shadow: var(--shadow-soft);
            overflow: hidden;
            transition: box-shadow 0.18s ease, transform 0.18s ease;
        }

        .price-page-card:hover {
            box-shadow: var(--shadow-elevated);
            transform: translateY(-2px);
        }

        .price-page-media {
            display: block;
            position: relative;
            background: var(--muted-bg);
            overflow: hidden;
        }

        .price-page-media img {
            width: 100%;
            height: 12rem;
            object-fit: cover;
            transition: transform 0.18s ease;
        }

        .price-page-card:hover .price-page-media img {
            transform: scale(1.02);
        }

        .price-page-status {
            position: absolute;
            top: 0.5rem;
            left: 0.5rem;
        }

        .price-page-spec-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.25rem;
            color: var(--muted);
            font-size: 0.75rem;
        }
    </style>

    <section class="container-page py-8">
        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-end justify-content-between gap-3">
            <div>
                <h1 class="text-2xl fw-semibold mb-1">{{ $config['label'] }}</h1>
                <p class="text-sm text-muted mb-0">{{ $config['desc'] }} &middot; {{ $list->count() }} devices</p>
            </div>
            <a href="{{ route('mobiles') }}" class="btn btn-explora-outline rounded-pill">
                <i class="bi bi-phone"></i>
                All mobiles
            </a>
        </div>

        <div class="mt-6 row row-cols-2 row-cols-md-4 g-4">
            @forelse ($list as $mobile)
                <div class="col">
                    <article class="price-page-card h-100">
                        <a href="{{ route('mobiles.show', ['slug' => $mobile['slug']]) }}" class="price-page-media">
                            <img src="{{ $mobile['image'] }}" alt="{{ $mobile['model'] }}">
                            <span class="badge-ui price-page-status {{ $mobile['status'] === 'Upcoming' ? 'outline' : '' }}">{{ $mobile['status'] }}</span>
                        </a>
                        <div class="p-4">
                            <div class="text-xs text-muted">{{ $mobile['brand'] }}</div>
                            <a href="{{ route('mobiles.show', ['slug' => $mobile['slug']]) }}" class="d-block fw-semibold text-sm hover:text-primary text-truncate">
                                {{ $mobile['model'] }}
                            </a>
                            <div class="rating-line mt-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star-fill"></i>
                                @endfor
                                <small>{{ number_format($mobile['rating'], 1) }}</small>
                            </div>

                            <div class="price-page-spec-grid mt-2">
                                <div class="text-truncate">{{ $mobile['ram'] }}GB / {{ $mobile['storage'] }}GB</div>
                                <div class="text-truncate">{{ $mobile['battery'] }} mAh</div>
                                <div class="text-truncate">{{ number_format($mobile['displaySize'], 1) }}"</div>
                                <div class="text-truncate">{{ $mobile['network'] }}</div>
                            </div>

                            <div class="mt-3 d-flex align-items-end justify-content-between gap-2">
                                <div class="min-w-0">
                                    <div class="fw-semibold text-primary text-sm">{{ $formatPrice($mobile['price'], $mobile['currency']) }}</div>
                                    <div class="text-xs text-muted text-decoration-line-through">{{ $formatPrice($mobile['oldPrice'], $mobile['currency']) }}</div>
                                </div>
                                <label class="compare-check">
                                    <input
                                        type="checkbox"
                                        value="{{ $mobile['slug'] }}"
                                        data-compare-toggle
                                        data-slug="{{ $mobile['slug'] }}"
                                        data-name="{{ $mobile['model'] }}"
                                        data-brand="{{ $mobile['brand'] }}"
                                        data-image="{{ $mobile['image'] }}"
                                    >
                                    <span>Compare</span>
                                </label>
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state text-center p-5">
                        <h2 class="h5 fw-semibold mb-2">No mobiles in this range</h2>
                        <p class="text-muted mb-3">Try a different price category or browse the complete catalog.</p>
                        <a href="{{ route('mobiles') }}" class="btn btn-explora rounded-pill">Browse mobiles</a>
                    </div>
                </div>
            @endforelse
        </div>
    </section>
@endif
@endsection
