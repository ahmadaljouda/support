@extends('layouts.base')
@section('title', __('messages.admin_login'))
@section('bodyClass', 'login-page')
@section('shell')
<main class="login-shell entrance">
    <aside class="login-art">
        <div class="brand">@include('partials.brand')</div>
        <div class="login-illustration" aria-hidden="true">
            <div class="orbit orbit-outer"></div><div class="orbit orbit-middle"></div><div class="orbit orbit-inner"></div>
            <div class="orbit-point point-one"></div><div class="orbit-point point-two"></div><div class="orbit-point point-three"></div>
            <div class="hero-emblem"><span class="brand-symbol large-symbol"><span></span><span></span></span></div>
        </div>
        <div class="login-art-copy"><h2>{{ __('messages.login_visual') }}</h2><p>{{ __('messages.login_visual_text') }}</p></div>
    </aside>
    <section class="login-content">
        <div class="login-top">
            <span class="muted">{{ __('messages.admin_portal') }}</span>
            @include('partials.controls')
        </div>
        <div class="login-form">
            <h1>{{ __('messages.login_title') }}</h1>
            <p class="muted">{{ __('messages.login_intro') }}</p>
            @include('partials.errors')
            <form action="{{ url('/admin/login') }}" method="POST" data-loading>
                @csrf
                <div class="field"><label for="email">{{ __('messages.email') }}</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" placeholder="{{ __('messages.email_placeholder') }}" required></div>
                <div class="field"><label for="password">{{ __('messages.password') }}</label>
                    <div class="password-wrap">
                        <input id="password" name="password" type="password" autocomplete="current-password" placeholder="{{ __('messages.password_placeholder') }}" required>
                        <button type="button" class="password-toggle" data-password="#password" data-show="{{ __('messages.show_password') }}" data-hide="{{ __('messages.hide_password') }}" aria-pressed="false">{{ __('messages.show_password') }}</button>
                    </div>
                </div>
                <button type="submit" class="button primary-button login-submit">{{ __('messages.login') }} <span aria-hidden="true">↗</span></button>
            </form>
        </div>
        <small class="login-footer" dir="ltr">© {{ date('Y') }} Soft Circle</small>
    </section>
</main>
@endsection
