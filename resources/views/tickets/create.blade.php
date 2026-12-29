@extends('layouts.customer')
@section('title', __('messages.create_ticket'))
@section('content')
<div class="form-page entrance">
    <div class="page-heading">
        <a class="back-link" href="{{ url('/') }}"><span aria-hidden="true">‹</span> {{ __('messages.return_home') }}</a>
        <h1>{{ __('messages.create_ticket') }}</h1>
        <p>{{ __('messages.create_intro') }}</p>
    </div>
    @if(session('success'))
        <div class="notice notice-success" role="status"><span class="notice-icon">✓</span><div><strong>{{ __('messages.success') }}</strong></div></div>
    @endif
    @if(session('tracking_token'))
        <section class="panel tracking-card">
            <h2>{{ __('messages.tracking_token') }}</h2>
            <p>{{ __('messages.save_token') }}</p>
            <div class="copy-row">
                <input id="ticket-code" type="text" value="{{ session('tracking_token') }}" dir="ltr" readonly aria-label="{{ __('messages.tracking_token') }}">
                <button type="button" class="button secondary-button" data-copy="#ticket-code" data-copied="{{ __('messages.copied') }}" data-failed="{{ __('messages.copy_failed') }}">{{ __('messages.copy') }}</button>
            </div>
            <a class="text-link" href="{{ url('/tickets/track') }}">{{ __('messages.track') }} <span aria-hidden="true">↗</span></a>
        </section>
    @endif
    <section class="panel form-panel">
        @include('partials.errors')
        <form action="{{ url('/tickets') }}" method="POST" enctype="multipart/form-data" data-loading>
            @csrf
            <div class="form-grid">
                <div class="field"><label for="customer_name">{{ __('messages.name') }} *</label><input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name') }}" maxlength="255" autocomplete="name" required></div>
                <div class="field"><label for="customer_email">{{ __('messages.email') }} *</label><input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email') }}" maxlength="255" autocomplete="email" placeholder="{{ __('messages.email_placeholder') }}" required></div>
                <div class="field full"><label for="subject">{{ __('messages.subject') }} *</label><input id="subject" name="subject" type="text" value="{{ old('subject') }}" maxlength="255" required></div>
                <div class="field full"><label for="description">{{ __('messages.description') }} *</label><textarea id="description" name="description" rows="5" required>{{ old('description') }}</textarea><small>{{ __('messages.submit_hint') }}</small></div>
                <div class="field full">
                    <label for="image">{{ __('messages.image') }} <small>({{ __('messages.optional') }})</small></label>
                    <div class="upload-zone" data-upload data-error="{{ __('messages.bad_image') }}">
                        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif,image/bmp" class="native-file">
                        <div class="upload-empty">
                            <span class="upload-icon" aria-hidden="true">↑</span>
                            <strong>{{ __('messages.drop_image') }}</strong>
                            <span>{{ __('messages.file_hint') }}</span>
                            <button class="button secondary-button small-button" type="button" data-pick>{{ __('messages.choose_image') }}</button>
                        </div>
                        <div class="upload-preview" hidden>
                            <img data-preview alt="{{ __('messages.file_selected') }}">
                            <span data-filename dir="auto"></span>
                            <button type="button" class="button secondary-button small-button" data-remove>{{ __('messages.remove') }}</button>
                        </div>
                        <p class="upload-error" data-upload-error hidden role="alert"></p>
                    </div>
                </div>
            </div>
            <div class="form-footer">
                <small>{{ __('messages.required_fields') }}</small>
                <button type="submit" class="button primary-button">{{ __('messages.submit') }} <span class="direction-arrow" aria-hidden="true">↗</span></button>
            </div>
        </form>
    </section>
</div>
@endsection
