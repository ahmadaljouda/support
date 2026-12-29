@extends('layouts.customer')
@section('title', __('messages.support'))
@section('content')
<section class="home-hero entrance">
    <div class="hero-copy">
        <p class="eyebrow">{{ __('messages.portal') }}</p>
        <h1>{{ __('messages.home_title') }}</h1>
        <p class="hero-description">{{ __('messages.home_intro') }}</p>
        <a class="button primary-button" href="{{ url('/tickets/create') }}">{{ __('messages.create_ticket') }} <span class="direction-arrow" aria-hidden="true">↗</span></a>
    </div>
    <div class="hero-art" aria-hidden="true">
        <div class="orbit orbit-outer"></div><div class="orbit orbit-middle"></div><div class="orbit orbit-inner"></div>
        <div class="orbit-point point-one"></div><div class="orbit-point point-two"></div><div class="orbit-point point-three"></div>
        <div class="hero-emblem"><span class="brand-symbol large-symbol"><span></span><span></span></span></div>
    </div>
</section>
<section class="action-grid entrance delay-one">
    <a class="action-card" href="{{ url('/tickets/create') }}">
        <span class="action-icon" aria-hidden="true">+</span>
        <div><h2>{{ __('messages.new_ticket') }}</h2><p>{{ __('messages.create_card') }}</p></div>
        <span class="card-arrow" aria-hidden="true">↗</span>
    </a>
    <a class="action-card" href="{{ url('/tickets/track') }}">
        <span class="action-icon action-icon-alt" aria-hidden="true">⌕</span>
        <div><h2>{{ __('messages.track') }}</h2><p>{{ __('messages.track_card') }}</p></div>
        <span class="card-arrow" aria-hidden="true">↗</span>
    </a>
</section>
@endsection
