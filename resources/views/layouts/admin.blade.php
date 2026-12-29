@extends('layouts.base')
@section('bodyClass', 'admin-page')
@section('shell')
<div class="admin-shell">
    <aside class="sidebar" id="admin-sidebar">
        <a class="brand" aria-label="Soft Circle" href="{{ url('/admin/tickets') }}">@include('partials.brand')</a>
        <p class="sidebar-caption">{{ __('messages.admin_portal') }}</p>
        <nav class="sidebar-nav">
            <a aria-label="{{ __('messages.overview') }}" href="{{ url('/admin/tickets') }}" class="{{ request()->is('admin/tickets') ? 'active' : '' }}"><span class="nav-symbol" aria-hidden="true">▦</span><span>{{ __('messages.overview') }}</span></a>
            <a aria-label="{{ __('messages.all_tickets') }}" href="{{ url('/admin/tickets') }}#tickets" class="{{ request()->is('admin/tickets/*') ? 'active' : '' }}"><span class="nav-symbol" aria-hidden="true">▤</span><span>{{ __('messages.all_tickets') }}</span></a>
        </nav>
        <div class="sidebar-bottom">
            <div class="account"><span class="avatar" aria-hidden="true">{{ mb_substr(auth()->user()->name, 0, 1) }}</span><div><small>{{ __('messages.account') }}</small><strong dir="auto">{{ auth()->user()->name }}</strong></div></div>
            <form action="{{ url('/admin/logout') }}" method="POST">@csrf<button type="submit" class="logout-button" aria-label="{{ __('messages.logout') }}"><span aria-hidden="true">↪</span><span>{{ __('messages.logout') }}</span></button></form>
        </div>
    </aside>
    <button type="button" class="sidebar-overlay" data-sidebar-close aria-label="{{ __('messages.close') }}"></button>
    <section class="admin-main">
        <header class="admin-header">
            <button type="button" class="icon-button menu-button" data-sidebar-toggle aria-controls="admin-sidebar" aria-expanded="true" aria-label="{{ __('messages.menu') }}">☰</button>
            <span class="header-title">@yield('title')</span>
            @include('partials.controls')
        </header>
        <main class="admin-content">
            @yield('content')
        </main>
    </section>
</div>
@endsection
