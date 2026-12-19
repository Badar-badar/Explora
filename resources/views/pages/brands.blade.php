@extends('layouts.app')

@section('content')
<section class="container-page brands-react-page">
    <h1 class="brands-react-title">All Brands</h1>
    <p class="brands-react-subtitle">Explore mobiles by manufacturer</p>
    <div class="brands-react-grid">
        @forelse ($brands as $brand)
            <a href="{{ route('brands.detail', $brand->slug) }}" class="brands-react-card">
                @if ($brand->image_url)<img src="{{ $brand->image_url }}" alt="{{ $brand->name }}" class="brands-react-icon" style="object-fit:cover">@else<div class="brands-react-icon">{{ substr($brand->name, 0, 1) }}</div>@endif
                <div class="brands-react-name">{{ $brand->name }}</div>
                <div class="brands-react-meta">{{ $brand->mobiles_count }} devices</div>
                @if ($brand->mobiles->isNotEmpty())<div class="brands-react-latest">Latest: {{ $brand->mobiles->first()->model }}</div>@endif
            </a>
        @empty
            <p>No brands are available yet.</p>
        @endforelse
    </div>
</section>
@endsection
