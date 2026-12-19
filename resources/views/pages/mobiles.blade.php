@extends('layouts.app')

@php
    $rupees = fn ($amount) => 'PKR ' . number_format($amount);
    $brandOrder = ['Apple', 'Samsung', 'Xiaomi', 'Redmi', 'Poco', 'Oppo', 'Vivo', 'Realme', 'OnePlus', 'Infinix', 'Tecno', 'Motorola', 'Google Pixel', 'Honor'];
    $brands = collect($brandOrder)->merge(collect($allPhones ?? $phones)->pluck('brand'))->unique()->values();
    $selectedBrands = $filters['brand'] ?? [];
    $selectedRam = array_map('intval', $filters['ram'] ?? []);
    $selectedStorage = array_map('intval', $filters['storage'] ?? []);
    $selectedNetwork = $filters['network'] ?? [];
    $selectedStatus = $filters['status'] ?? [];
    $selectedCategory = $filters['category'] ?? [];
    $selectedRefresh = array_map('intval', $filters['refresh'] ?? []);
    $selectedRating = array_map('floatval', $filters['rating'] ?? []);
    $selectedPrice = $filters['price'] ?? 500000;
    $selectedSort = $filters['sort'] ?? 'latest';
    $selectedSearch = $filters['search'] ?? '';
    $filterGroups = [
        ['id' => 'Network', 'name' => 'network', 'label' => 'Network', 'options' => ['4G', '5G'], 'selected' => $selectedNetwork],
        ['id' => 'Status', 'name' => 'status', 'label' => 'Launch', 'options' => ['Latest', 'Upcoming', 'Popular', 'Discontinued'], 'selected' => $selectedStatus],
        ['id' => 'Category', 'name' => 'category', 'label' => 'Category', 'options' => ['Gaming', 'Camera', 'Budget', 'Premium', 'Battery', 'Student', 'Business'], 'selected' => $selectedCategory],
        ['id' => 'Refresh', 'name' => 'refresh', 'label' => 'Refresh Rate', 'options' => [60, 90, 120, 144], 'selected' => $selectedRefresh],
        ['id' => 'Rating', 'name' => 'rating', 'label' => 'Rating', 'options' => [['Any', 0], ['3+', 3], ['3.5+', 3.5], ['4+', 4], ['4.5+', 4.5]], 'selected' => $selectedRating],
    ];
@endphp

@section('content')
<section class="container-page py-6 mobiles-page">
    <div class="catalog-toolbar">
        <div>
            <h1 class="text-2xl fw-semibold mb-1">All Mobiles</h1>
            <p class="text-sm text-muted mb-0">{{ $phones->total() }} devices in the static Explora catalog</p>
        </div>
        <form class="d-flex align-items-center gap-2 flex-wrap" action="{{ route('mobiles') }}" method="get" data-sort-form>
            @if ($selectedSearch !== '')
                <input type="hidden" name="search" value="{{ $selectedSearch }}">
            @endif
            @foreach (($filters['brand'] ?? []) as $brand)
                <input type="hidden" name="brand[]" value="{{ $brand }}">
            @endforeach
            @foreach (($filters['ram'] ?? []) as $ram)
                <input type="hidden" name="ram[]" value="{{ $ram }}">
            @endforeach
             
            @foreach (($filters['storage'] ?? []) as $storage)
                <input type="hidden" name="storage[]" value="{{ $storage }}">
            @endforeach
            @foreach (['network', 'status', 'category', 'refresh', 'rating'] as $filterKey)
                @foreach (($filters[$filterKey] ?? []) as $filterValue)
                    <input type="hidden" name="{{ $filterKey }}[]" value="{{ $filterValue }}">
                @endforeach
            @endforeach
            <input type="hidden" name="price" value="{{ $filters['price'] ?? 500000 }}">
            <button class="btn btn-explora-outline btn-sm rounded-pill d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#filterSheet">
                <i class="bi bi-sliders"></i> Filters
            </button>
            <select class="form-select form-select-sm catalog-select" name="sort" data-auto-submit>
                <option value="latest" @selected(($filters['sort'] ?? 'latest') === 'latest')>Latest</option>
                <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Price: Low to High</option>
                <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Price: High to Low</option>
                <option value="popularity" @selected(($filters['sort'] ?? '') === 'popularity')>Popularity</option>
                <option value="rating" @selected(($filters['sort'] ?? '') === 'rating')>Rating</option>
            </select>
            <div class="view-toggle">
                <button type="button" class="active" aria-label="Grid view"><i class="bi bi-grid-3x3-gap"></i></button>
                <button type="button" aria-label="List view"><i class="bi bi-list-ul"></i></button>
            </div>
        </form>
    </div>

    <div class="catalog-layout">
        <aside class="filter-sidebar d-none d-lg-block">
            @php $filterId = 'desktop'; @endphp
            <form class="filter-panel" action="{{ route('mobiles') }}" method="get" data-filter-form>
                @if ($selectedSearch !== '')
                    <input type="hidden" name="search" value="{{ $selectedSearch }}">
                @endif
                <input type="hidden" name="sort" value="{{ $selectedSort }}">

                <div class="filter-panel-head">
                    <h2>Filters</h2>
                    <a href="{{ route('mobiles') }}" class="filter-reset">Reset</a>
                </div>

                <div class="accordion filter-accordion" id="mobileFilters{{ $filterId }}">
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#filterBrand{{ $filterId }}" aria-expanded="true" aria-controls="filterBrand{{ $filterId }}">Brand</button>
                        </h3>
                        <div id="filterBrand{{ $filterId }}" class="accordion-collapse collapse show">
                            <div class="accordion-body">
                                <div class="filter-check-grid">
                                    @foreach ($brands as $brand)
                                        <label>
                                            <input type="checkbox" name="brand[]" value="{{ $brand }}" @checked(in_array($brand, $selectedBrands, true)) data-auto-submit>
                                            <span>{{ $brand }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#filterPrice{{ $filterId }}" aria-expanded="true" aria-controls="filterPrice{{ $filterId }}">Price</button>
                        </h3>
                        <div id="filterPrice{{ $filterId }}" class="accordion-collapse collapse show">
                            <div class="accordion-body">
                                <input type="range" class="form-range filter-price-range" name="price" min="0" max="500000" value="{{ $selectedPrice }}" step="5000" data-filter-price data-auto-submit-on-release>
                                <div class="filter-price-labels">
                                    <span>PKR 0</span>
                                    <span data-price-label>PKR {{ number_format($selectedPrice) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#filterRam{{ $filterId }}" aria-expanded="true" aria-controls="filterRam{{ $filterId }}">RAM</button>
                        </h3>
                        <div id="filterRam{{ $filterId }}" class="accordion-collapse collapse show">
                            <div class="accordion-body">
                                <div class="filter-toggle-group">
                                    @foreach ([4, 6, 8, 12, 16] as $ram)
                                        <label class="filter-pill">
                                            <input type="checkbox" name="ram[]" value="{{ $ram }}" @checked(in_array($ram, $selectedRam, true)) data-auto-submit>
                                            <span>{{ $ram }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#filterStorage{{ $filterId }}" aria-expanded="true" aria-controls="filterStorage{{ $filterId }}">Storage</button>
                        </h3>
                        <div id="filterStorage{{ $filterId }}" class="accordion-collapse collapse show">
                            <div class="accordion-body">
                                <div class="filter-toggle-group">
                                    @foreach ([64, 128, 256, 512, 1024] as $storage)
                                        <label class="filter-pill">
                                            <input type="checkbox" name="storage[]" value="{{ $storage }}" @checked(in_array($storage, $selectedStorage, true)) data-auto-submit>
                                            <span>{{ $storage }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    @foreach ($filterGroups as $group)
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#filter{{ $group['id'] }}{{ $filterId }}" aria-expanded="true" aria-controls="filter{{ $group['id'] }}{{ $filterId }}">{{ $group['label'] }}</button>
                            </h3>
                            <div id="filter{{ $group['id'] }}{{ $filterId }}" class="accordion-collapse collapse show">
                                <div class="accordion-body">
                                    <div class="filter-toggle-group">
                                        @foreach ($group['options'] as $option)
                                            @php
                                                [$label, $value] = is_array($option) ? $option : [$option, $option];
                                                $selectedValues = $group['selected'];
                                                $isSelected = in_array($value, $selectedValues, true) || in_array((string) $value, array_map('strval', $selectedValues), true);
                                            @endphp
                                            <label class="filter-pill">
                                                <input type="checkbox" name="{{ $group['name'] }}[]" value="{{ $value }}" @checked($isSelected) data-auto-submit>
                                                <span>{{ $label }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </form>
        </aside>

        <div>
            <div class="row g-4">
                @forelse ($phones as $phone)
                    <div class="col-6 col-md-4">
                        <article class="catalog-card mobile-react-card">
                            <a href="{{ route('mobiles.show', $phone['slug']) }}" class="catalog-image">
                                <img src="{{ $phone['image'] }}" alt="{{ $phone['brand'] }} {{ $phone['model'] }}">
                                <span class="badge-ui {{ $phone['status'] === 'Upcoming' ? 'outline' : '' }}">{{ $phone['status'] }}</span>
                            </a>
                            <div class="p-4">
                                <div class="text-xs text-muted">{{ $phone['brand'] }}</div>
                                <a href="{{ route('mobiles.show', $phone['slug']) }}" class="catalog-title">{{ $phone['model'] }}</a>
                                <div class="rating-line mt-1">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="bi bi-star-fill"></i>
                                    @endfor
                                    <small>{{ number_format($phone['rating'], 1) }}</small>
                                </div>
                                <div class="catalog-specs mt-2">
                                    <span>{{ $phone['ram'] }}GB / {{ $phone['storage'] }}GB</span>
                                    <span>{{ $phone['battery'] }} mAh</span>
                                    <span>{{ number_format($phone['displaySize'], 1) }}"</span>
                                    <span>{{ $phone['network'] }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-end mt-3 gap-2">
                                    <span>
                                        <strong class="text-primary text-sm">{{ $rupees($phone['price']) }}</strong>
                                        <small class="text-muted text-decoration-line-through d-block">{{ $rupees($phone['oldPrice']) }}</small>
                                    </span>
                                    <label class="compare-check">
                                        <input
                                            type="checkbox"
                                            value="{{ $phone['slug'] }}"
                                            data-compare-toggle
                                            data-slug="{{ $phone['slug'] }}"
                                            data-name="{{ $phone['model'] }}"
                                            data-brand="{{ $phone['brand'] }}"
                                            data-image="{{ $phone['image'] }}"
                                        >
                                        <span>Compare</span>
                                    </label>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state p-5 text-center">
                            <h2 class="h5 fw-semibold mb-2">No mobiles found</h2>
                            <p class="text-muted mb-3">Try a wider price range or clear a filter.</p>
                            <a href="{{ route('mobiles') }}" class="btn btn-explora rounded-pill">Reset filters</a>
                        </div>
                    </div>
                @endforelse
            </div>

            @if ($phones->hasPages())
            <nav class="pagination-wrap mt-8" aria-label="pagination">
                <ul class="pagination-list">
                    <li>
                        <a href="{{ $phones->previousPageUrl() ?? '#' }}" class="page-link-ui wide {{ $phones->onFirstPage() ? 'disabled' : '' }}" aria-label="Previous page">
                            <i class="bi bi-chevron-left"></i><span>Previous</span>
                        </a>
                    </li>
                    @foreach ($phones->getUrlRange(1, $phones->lastPage()) as $page => $url)
                        <li>
                            <a href="{{ $url }}" class="page-link-ui {{ $phones->currentPage() === $page ? 'active' : '' }}" aria-label="Page {{ $page }}">{{ $page }}</a>
                        </li>
                    @endforeach
                    <li>
                        <a href="{{ $phones->nextPageUrl() ?? '#' }}" class="page-link-ui wide {{ $phones->hasMorePages() ? '' : 'disabled' }}" aria-label="Next page">
                            <span>Next</span><i class="bi bi-chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
            @endif
        </div>
    </div>
</section>

<div class="offcanvas offcanvas-start" tabindex="-1" id="filterSheet">
    <div class="offcanvas-header">
        <h2 class="h6 mb-0">Filters</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        @php $filterId = 'mobile'; @endphp
        <form class="filter-panel" action="{{ route('mobiles') }}" method="get" data-filter-form>
            @if ($selectedSearch !== '')
                <input type="hidden" name="search" value="{{ $selectedSearch }}">
            @endif
            <input type="hidden" name="sort" value="{{ $selectedSort }}">

            <div class="filter-panel-head">
                <h2>Filters</h2>
                <a href="{{ route('mobiles') }}" class="filter-reset">Reset</a>
            </div>

            <div class="accordion filter-accordion" id="mobileFilters{{ $filterId }}">
                <div class="accordion-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#filterBrand{{ $filterId }}" aria-expanded="true" aria-controls="filterBrand{{ $filterId }}">Brand</button>
                    </h3>
                    <div id="filterBrand{{ $filterId }}" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="filter-check-grid">
                                @foreach ($brands as $brand)
                                    <label>
                                        <input type="checkbox" name="brand[]" value="{{ $brand }}" @checked(in_array($brand, $selectedBrands, true)) data-auto-submit>
                                        <span>{{ $brand }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#filterPrice{{ $filterId }}" aria-expanded="true" aria-controls="filterPrice{{ $filterId }}">Price</button>
                    </h3>
                    <div id="filterPrice{{ $filterId }}" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <input type="range" class="form-range filter-price-range" name="price" min="0" max="500000" value="{{ $selectedPrice }}" step="5000" data-filter-price data-auto-submit-on-release>
                            <div class="filter-price-labels">
                                <span>PKR 0</span>
                                <span data-price-label>PKR {{ number_format($selectedPrice) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#filterRam{{ $filterId }}" aria-expanded="true" aria-controls="filterRam{{ $filterId }}">RAM</button>
                    </h3>
                    <div id="filterRam{{ $filterId }}" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="filter-toggle-group">
                                @foreach ([4, 6, 8, 12, 16] as $ram)
                                    <label class="filter-pill">
                                        <input type="checkbox" name="ram[]" value="{{ $ram }}" @checked(in_array($ram, $selectedRam, true)) data-auto-submit>
                                        <span>{{ $ram }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#filterStorage{{ $filterId }}" aria-expanded="true" aria-controls="filterStorage{{ $filterId }}">Storage</button>
                    </h3>
                    <div id="filterStorage{{ $filterId }}" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="filter-toggle-group">
                                @foreach ([64, 128, 256, 512, 1024] as $storage)
                                    <label class="filter-pill">
                                        <input type="checkbox" name="storage[]" value="{{ $storage }}" @checked(in_array($storage, $selectedStorage, true)) data-auto-submit>
                                        <span>{{ $storage }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                @foreach ($filterGroups as $group)
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#filter{{ $group['id'] }}{{ $filterId }}" aria-expanded="true" aria-controls="filter{{ $group['id'] }}{{ $filterId }}">{{ $group['label'] }}</button>
                        </h3>
                        <div id="filter{{ $group['id'] }}{{ $filterId }}" class="accordion-collapse collapse show">
                            <div class="accordion-body">
                                <div class="filter-toggle-group">
                                    @foreach ($group['options'] as $option)
                                        @php
                                            [$label, $value] = is_array($option) ? $option : [$option, $option];
                                            $selectedValues = $group['selected'];
                                            $isSelected = in_array($value, $selectedValues, true) || in_array((string) $value, array_map('strval', $selectedValues), true);
                                        @endphp
                                        <label class="filter-pill">
                                            <input type="checkbox" name="{{ $group['name'] }}[]" value="{{ $value }}" @checked($isSelected) data-auto-submit>
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </form>
    </div>
</div>
@endsection
