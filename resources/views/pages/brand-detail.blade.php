@extends('layouts.app')

@section('content')
<section class="container-page brand-detail-react-page">
    <div class="brand-detail-hero">
        <div class="brand-detail-kicker">Brand</div>
        <h1 class="brand-detail-title">{{ $brand->name }}</h1>
        <p class="brand-detail-copy">{{ $brand->description }}</p>
        <div class="brand-detail-stats"><div><span>Devices:</span> <strong>{{ $brand->mobiles->count() }}</strong></div>@if($brand->founded_year)<div><span>Founded:</span> <strong>{{ $brand->founded_year }}</strong></div>@endif</div>
    </div>
    <h2 class="brand-detail-section-title">All {{ $brand->name }} mobiles</h2>
    <div class="brand-detail-grid">
        @forelse ($brand->mobiles as $device)
            <article class="brand-phone-card">
                <a href="{{ route('mobiles.show', $device->slug) }}" class="brand-phone-image"><img src="{{ $device->image }}" alt="{{ $device->model }}"><span>{{ $device->status }}</span></a>
                <div class="brand-phone-body"><div class="brand-phone-brand">{{ $brand->name }}</div><a href="{{ route('mobiles.show', $device->slug) }}" class="brand-phone-title">{{ $device->model }}</a>
                    <div class="brand-phone-rating"><i class="bi bi-star-fill"></i><small>{{ number_format($device->rating, 1) }}</small></div>
                    <div class="brand-phone-footer"><strong>PKR {{ number_format($device->price) }}</strong><span>Compare</span></div>
                </div>
            </article>
        @empty
            <p>No published phones for this brand yet.</p>
        @endforelse
    </div>
</section>
@endsection
