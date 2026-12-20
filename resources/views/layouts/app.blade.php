<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/explora-mark.svg') }}">
    @php
        $siteName = $siteSettings['site_name'] ?? 'Explora';
        $pageTitle = $title ?? 'Mobile intelligence';
        $documentTitle = $pageTitle === $siteName ? $siteName : "{$pageTitle} | {$siteName}";
        $description = \Illuminate\Support\Str::limit(trim(strip_tags($metaDescription ?? 'Explore smartphones, specifications, prices, reviews, and buying guides on '.$siteName.'.')), 160, '');
        $canonical = $canonicalUrl ?? url()->current();
        $shareImage = empty($metaImage) ? null : (str_starts_with($metaImage, 'http') ? $metaImage : asset($metaImage));
    @endphp
    <title>{{ $documentTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="robots" content="{{ $metaRobots ?? 'index,follow' }}">
    <link rel="canonical" href="{{ $canonical }}">
    <meta property="og:type" content="{{ $ogType ?? 'website' }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $documentTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    @if($shareImage)<meta property="og:image" content="{{ $shareImage }}">@endif
    <meta name="twitter:card" content="{{ $shareImage ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $documentTitle }}">
    <meta name="twitter:description" content="{{ $description }}">
    @if($shareImage)<meta name="twitter:image" content="{{ $shareImage }}">@endif
    @if(!empty($structuredData))<script type="application/ld+json">@json($structuredData)</script>@endif
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
