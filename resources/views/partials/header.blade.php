@php
    $nav = [
        ['href' => route('mobiles'), 'label' => 'Mobiles', 'route' => 'mobiles'],
        ['href' => route('brands'), 'label' => 'Brands', 'route' => 'brands'],
        ['href' => route('compare'), 'label' => 'Compare', 'route' => 'compare'],
        ['href' => route('reviews'), 'label' => 'Reviews', 'route' => 'reviews'],
    ];
    if ($siteSettings['show_upcoming'] ?? true) $nav[] = ['href' => route('upcoming'), 'label' => 'Upcoming', 'route' => 'upcoming'];
    if ($siteSettings['enable_ai'] ?? true) $nav[] = ['href' => route('ai'), 'label' => 'AI Assistant', 'route' => 'ai'];
    $searchPhones = collect($searchPhones ?? []);
@endphp

<header class="site-header sticky-top">
    <div class="header-shell d-flex align-items-center gap-4">
        <a href="{{ route('home') }}" class="brand-link d-flex align-items-center gap-3 shrink-0">
            <span class="brand-mark"><img src="{{ asset('images/explora-mark.svg') }}" alt=""></span>
            <span class="d-none d-sm-flex flex-column lh-1">
                <span class="font-display fw-bold brand-title tracking-tight">{{ $siteSettings['site_name'] ?? 'Explora' }}</span>
                <span class="brand-kicker">mobile intelligence</span>
            </span>
        </a>

        <nav class="d-none d-xxl-flex align-items-center header-nav">
            @foreach ($nav as $item)
                @if($item['route'] === 'brands')
                    <div class="dropdown">
                        <a href="{{ $item['href'] }}" class="nav-pill dropdown-toggle {{ request()->routeIs('brands*') ? 'active' : '' }}" data-bs-toggle="dropdown" aria-expanded="false">{{ $item['label'] }}</a>
                        <div class="dropdown-menu shadow border-0 rounded-3">
                            @foreach($headerBrands as $brand)<a class="dropdown-item" href="{{ route('brands.detail', $brand->slug) }}">{{ $brand->name }}</a>@endforeach
                            <div class="dropdown-divider"></div><a class="dropdown-item fw-semibold" href="{{ route('brands') }}">All brands</a>
                        </div>
                    </div>
                @else
                    <a href="{{ $item['href'] }}" class="nav-pill {{ request()->routeIs($item['route']) ? 'active' : '' }}">{{ $item['label'] }}</a>
                @endif
            @endforeach
        </nav>

        <div class="ms-auto search-wrap" data-header-search data-phones='@json($searchPhones)'>
            <div class="position-relative">
                <i class="bi bi-search search-icon"></i>
                <input class="form-control search-input" type="search" placeholder="Search phones, brands..." data-header-search-input autocomplete="off">
                <div class="search-results" data-header-search-results>
                    @foreach ($searchPhones->take(5) as $phone)
                        <a href="{{ $phone['url'] }}" class="search-result" data-search-result>
                            <img src="{{ $phone['image'] }}" alt="{{ $phone['name'] }}">
                            <span class="min-w-0">
                                <span class="d-block text-sm fw-semibold text-truncate">{{ $phone['name'] }}</span>
                                <span class="d-block text-xs text-muted text-truncate">{{ $phone['meta'] }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <a href="{{ route('compare') }}" class="btn btn-explora-outline header-action d-none d-xxl-inline-flex rounded-pill align-items-center gap-2" data-compare-link>
            <i class="bi bi-sliders2-vertical"></i>
            <span>Compare</span>
            <span class="badge compare-badge" data-compare-count>0</span>
        </a>
        @if($siteSettings['enable_ai'] ?? true)<a href="{{ route('ai') }}" class="btn btn-explora header-action d-none d-xxl-inline-flex rounded-pill align-items-center gap-2" data-ask-ai-link>
            <i class="bi bi-stars"></i>
            <span>Ask AI</span>
        </a>@endif

        <button class="btn btn-ghost d-xxl-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-label="Open menu">
            <i class="bi bi-list fs-4"></i>
        </button>
    </div>
</header>

<div class="offcanvas offcanvas-end mobile-sheet" tabindex="-1" id="mobileMenu">
    <div class="offcanvas-header">
        <div class="d-flex align-items-center gap-2">
            <span class="brand-mark"><img src="{{ asset('images/explora-mark.svg') }}" alt=""></span>
            <span class="fw-bold">{{ $siteSettings['site_name'] ?? 'Explora' }}</span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div class="d-flex flex-column gap-1">
            @foreach ($nav as $item)
                <a href="{{ $item['href'] }}" class="mobile-nav-link">{{ $item['label'] }}</a>
                @if($item['route'] === 'brands')
                    @foreach($headerBrands as $brand)<a href="{{ route('brands.detail', $brand->slug) }}" class="mobile-nav-link ps-4 text-muted">{{ $brand->name }}</a>@endforeach
                @endif
            @endforeach
            <a href="{{ route('admin') }}" class="mobile-nav-link text-muted">Admin</a>
        </div>
    </div>
</div>
