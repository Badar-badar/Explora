@extends('layouts.app')
@php
    $structuredData = [
        '@context' => 'https://schema.org', '@type' => 'BlogPosting',
        'headline' => $article->title, 'description' => $metaDescription,
        'datePublished' => $article->published_at?->toAtomString(),
        'dateModified' => $article->updated_at?->toAtomString(),
        'author' => ['@type' => 'Person', 'name' => $article->author?->name ?? 'Editorial Team'],
        'publisher' => ['@type' => 'Organization', 'name' => $siteSettings['site_name'] ?? 'Explora'],
        'mainEntityOfPage' => route('reviews.show', $article->slug),
    ];
    if ($article->cover_image_url) $structuredData['image'] = $article->cover_image_url;
@endphp
@section('content')
<article class="container-page review-article py-8">
    <a href="{{ route('reviews') }}" class="review-back-link">&larr; Back to reviews</a>
    <div class="mt-4"><span class="review-badge">{{ $article->category }}</span></div>
    <h1 class="review-article-title">{{ $article->title }}</h1>
    <div class="review-article-meta">{{ $article->author?->name ?? 'Editorial Team' }} &middot; {{ $article->published_at?->format('M j, Y') }}</div>
    @if($article->cover_image_url)<img src="{{ $article->cover_image_url }}" alt="{{ $article->title }}" class="review-article-cover">@endif
    <div class="review-prose"><p class="review-lead">{{ $article->excerpt }}</p><div>{!! nl2br(e($article->content)) !!}</div></div>
</article>
@endsection
