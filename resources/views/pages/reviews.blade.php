@extends('layouts.app')
@section('content')
<section class="container-page reviews-page py-8">
    <h1 class="reviews-heading">Reviews &amp; Buying Guides</h1>
    <p class="reviews-subtitle">Editorial guides to help you choose</p>
    <div class="reviews-grid mt-6">
        @forelse ($blogs as $blog)
            <a href="{{ route('reviews.show', ['slug' => $blog->slug]) }}" class="review-card-link"><article class="review-card">
                @if($blog->cover_image_url)<img src="{{ $blog->cover_image_url }}" alt="{{ $blog->title }}" class="review-card-cover">@endif
                <div class="review-card-body"><span class="review-badge">{{ $blog->category }}</span><h2 class="review-card-title">{{ $blog->title }}</h2><p class="review-card-excerpt">{{ $blog->excerpt }}</p><div class="review-card-meta">{{ $blog->author?->name ?? 'Editorial Team' }} &middot; {{ $blog->published_at?->format('M j, Y') }}</div></div>
            </article></a>
        @empty
            <p>No published guides yet.</p>
        @endforelse
    </div>
</section>
@endsection
