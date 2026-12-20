@extends('layouts.app')

@php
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
