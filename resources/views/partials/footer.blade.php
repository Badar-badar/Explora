@php
    $socialLinks = [
        ['label' => 'X', 'icon' => 'bi-twitter-x', 'href' => '#'],
        ['label' => 'Instagram', 'icon' => 'bi-instagram', 'href' => '#'],
        ['label' => 'GitHub', 'icon' => 'bi-github', 'href' => '#'],
        ['label' => 'Email', 'icon' => 'bi-envelope', 'href' => 'mailto:' . ($siteSettings['contact_email'] ?? 'hello@explora.test')],
    ];

    $footerSections = [
        'Explore' => [
            ['label' => 'All Mobiles', 'href' => route('mobiles')],
            ['label' => 'Brands', 'href' => route('brands')],
            ['label' => 'Compare', 'href' => route('compare')],
        ],
        'By Price' => [
            ['label' => 'Under 30,000', 'href' => route('price', 'under-30000')],
            ['label' => 'Under 50,000', 'href' => route('price', 'under-50000')],
            ['label' => 'Under 100,000', 'href' => route('price', 'under-100000')],
            ['label' => 'Premium', 'href' => route('price', 'premium')],
            ['label' => 'Best Value', 'href' => route('price', 'best-value')],
        ],
        'Company' => [
            ['label' => 'Reviews & Guides', 'href' => route('reviews')],
            ['label' => 'Admin', 'href' => route('admin')],
        ],
    ];
    $footerSections['Categories'] = $footerCategories->map(fn ($category) => [
        'label' => $category->name,
        'href' => route('mobiles', ['category' => [$category->slug]]),
    ])->all();
    $footerSections['Brands'] = $footerBrands->map(fn ($brand) => [
        'label' => $brand->name,
        'href' => route('brands.detail', $brand->slug),
    ])->all();
    if ($siteSettings['show_upcoming'] ?? true) array_splice($footerSections['Explore'], 2, 0, [[ 'label' => 'Upcoming', 'href' => route('upcoming') ]]);
    if ($siteSettings['enable_ai'] ?? true) $footerSections['Company'][] = ['label' => 'AI Assistant', 'href' => route('ai')];
@endphp

<footer class="site-footer mt-20">
    <div class="container-page py-14">
        <div class="row g-5">
            <div class="col-md-5">
                <div class="d-flex align-items-center gap-2">
                    <span class="brand-mark"><i class="bi bi-compass"></i></span>
                    <span>
                        <span class="d-block font-display fw-bold fs-5 lh-1">{{ $siteSettings['site_name'] ?? 'Explora' }}</span>
                        <span class="brand-kicker">mobile intelligence</span>
                    </span>
                </div>
                <p class="mt-4 text-sm text-muted max-w-sm">
                    {{ $siteSettings['site_name'] ?? 'Explora' }} is your guide to modern smartphones - deep specs, real comparisons, and recommendations that actually fit you.
                </p>
                <div class="mt-4 d-flex gap-2">
                    @foreach ($socialLinks as $link)
                        <a href="{{ $link['href'] }}" class="social-link" aria-label="{{ $link['label'] }}">
                            <i class="bi {{ $link['icon'] }}"></i>
                        </a>
                    @endforeach
                </div>
            </div>
            @foreach ($footerSections as $heading => $links)
                <div class="col-6 col-md">
                    <h6 class="fw-semibold mb-3">{{ $heading }}</h6>
                    <ul class="footer-list">
                        @foreach ($links as $link)
                            <li><a href="{{ $link['href'] }}">{{ $link['label'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container-page py-4 d-flex justify-content-between flex-wrap gap-2 text-xs text-muted">
            <span>&copy; {{ date('Y') }} {{ $siteSettings['site_name'] ?? 'Explora' }}. Crafted with care.</span>
            <span>Prices are indicative and may vary by region.</span>
        </div>
    </div>
</footer>
