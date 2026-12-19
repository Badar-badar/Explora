@extends('layouts.app')

@php
    $mobiles = $mobiles ?? [
        [
            'id' => '1',
            'brand' => 'Apple',
            'model' => 'iPhone 16',
            'slug' => 'apple-iphone-16',
            'status' => 'Upcoming',
            'expectedLaunch' => '2026-Q1',
            'price' => 389999,
            'currency' => 'PKR',
            'processor' => 'Apple A18',
            'ram' => 8,
            'battery' => 4500,
            'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=600&h=800&q=80',
        ],
        [
            'id' => '2',
            'brand' => 'Samsung',
            'model' => 'Galaxy Z Flip6',
            'slug' => 'samsung-galaxy-z-flip6',
            'status' => 'Upcoming',
            'expectedLaunch' => '2026-Q1',
            'price' => 279999,
            'currency' => 'PKR',
            'processor' => 'Snapdragon 8 Gen 3',
            'ram' => 12,
            'battery' => 3700,
            'image' => 'https://images.unsplash.com/photo-1510557880182-3d4d3cba35a5?auto=format&fit=crop&w=600&h=800&q=80',
        ],
        [
            'id' => '3',
            'brand' => 'Nothing',
            'model' => 'Phone (3)',
            'slug' => 'nothing-phone-3',
            'status' => 'Upcoming',
            'expectedLaunch' => '2026-Q2',
            'price' => 199999,
            'currency' => 'PKR',
            'processor' => 'Snapdragon 8s Gen 3',
            'ram' => 12,
            'battery' => 5000,
            'image' => 'https://images.unsplash.com/photo-1601972602288-3be527b4f18d?auto=format&fit=crop&w=600&h=800&q=80',
        ],
    ];
    $list = collect($mobiles)->where('status', 'Upcoming')->values();
    $formatPrice = fn ($amount, $currency = 'PKR') => $currency . ' ' . number_format($amount);
@endphp

@section('content')
<section class="container-page upcoming-react-page">
    <h1 class="upcoming-react-title">Upcoming Mobiles</h1>
    <p class="upcoming-react-subtitle">Devices launching soon &middot; {{ $list->count() }} upcoming</p>

    <div class="upcoming-react-grid">
        @foreach ($list as $mobile)
            <article class="upcoming-react-card">
                <a href="{{ route('mobiles.show', ['slug' => $mobile['slug']]) }}" class="upcoming-react-media">
                    <img src="{{ $mobile['image'] }}" alt="{{ $mobile['model'] }}">
                </a>
                <div class="upcoming-react-body">
                    <span class="upcoming-react-badge">Upcoming</span>
                    <a href="{{ route('mobiles.show', ['slug' => $mobile['slug']]) }}" class="upcoming-react-name">
                        {{ $mobile['brand'] }} {{ $mobile['model'] }}
                    </a>
                    <div class="upcoming-react-date">
                        <i class="bi bi-calendar-event"></i>
                        <span>Expected {{ $mobile['expectedLaunch'] }}</span>
                    </div>
                    <div class="upcoming-react-price">
                        Expected price:
                        <strong>{{ $formatPrice($mobile['price'], $mobile['currency']) }}</strong>
                    </div>
                    <div class="upcoming-react-rumor">
                        Rumored: {{ $mobile['processor'] }} &middot; {{ $mobile['ram'] }}GB RAM &middot; {{ number_format($mobile['battery']) }} mAh
                    </div>
                    <button type="button" class="upcoming-react-button" data-notify-phone="{{ $mobile['model'] }}">
                        <i class="bi bi-bell"></i>
                        Notify me
                    </button>
                </div>
            </article>
        @endforeach
    </div>
</section>

<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="notifyToast" class="toast notify-toast" role="status" aria-live="polite" aria-atomic="true">
        <div class="toast-body d-flex align-items-center gap-2">
            <i class="bi bi-check-circle-fill text-success"></i>
            <span data-notify-toast-message></span>
        </div>
    </div>
</div>
@endsection
