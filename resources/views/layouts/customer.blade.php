@extends('layouts.base')
@section('bodyClass', 'customer-page')
@section('shell')
<header class="site-header">
    <div class="header-inner">
        <a href="{{ url('/') }}" class="brand">@include('partials.brand')</a>
        <nav class="customer-nav">
            <a class="{{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">{{ __('messages.home') }}</a>
            <a class="{{ request()->is('tickets/create') ? 'active' : '' }}" href="{{ url('/tickets/create') }}">{{ __('messages.new_ticket') }}</a>
            <a class="{{ request()->is('tickets/track') ? 'active' : '' }}" href="{{ url('/tickets/track') }}">{{ __('messages.track') }}</a>
        </nav>
        @include('partials.controls')
    </div>
</header>
<main class="customer-main">
    @yield('content')
</main>
<footer class="site-footer">
    <span dir="ltr">© {{ date('Y') }} Soft Circle</span>
    <span>{{ __('messages.support') }}</span>
</footer>
@endsection
