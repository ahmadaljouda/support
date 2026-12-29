@extends('layouts.customer')
@section('title', __('messages.track'))
@section('content')
<div class="form-page entrance">
    <div class="page-heading">
        <a class="back-link" href="{{ url('/') }}"><span aria-hidden="true">‹</span> {{ __('messages.return_home') }}</a>
        <h1>{{ __('messages.track') }}</h1>
        <p>{{ __('messages.track_intro') }}</p>
    </div>
    <section class="panel form-panel">
        @include('partials.errors')
        <form action="{{ url('/tickets/track') }}" method="POST" data-loading>
            @csrf
            <div class="field">
                <label for="tracking_token">{{ __('messages.tracking_token') }}</label>
                <div class="track-input">
                    <input id="tracking_token" name="tracking_token" type="text" dir="ltr" value="{{ old('tracking_token', isset($ticket) ? $ticket->tracking_token : '') }}" placeholder="{{ __('messages.token_placeholder') }}" maxlength="40" autocomplete="off" spellcheck="false" required>
                    <button class="button primary-button" type="submit">{{ __('messages.track') }}</button>
                </div>
            </div>
        </form>
    </section>
    @isset($ticket)
        <article class="panel result-panel entrance delay-one">
            <div class="panel-heading">
                <div><span class="muted">{{ __('messages.ticket_id') }} #{{ $ticket->id }}</span><h2 dir="auto">{{ $ticket->subject }}</h2></div>
                <span class="status status-{{ $ticket->status }}">{{ __('messages.' . $ticket->status) }}</span>
            </div>
            <h3>{{ __('messages.ticket_progress') }}</h3>
            <ol class="timeline">
                @foreach(['open', 'in_progress', 'closed'] as $step)
                    <li class="{{ $ticket->status == $step ? 'current' : (array_search($step, ['open', 'in_progress', 'closed']) < array_search($ticket->status, ['open', 'in_progress', 'closed']) ? 'complete' : '') }}">
                        <span class="step-dot">{{ $loop->iteration }}</span><span>{{ __('messages.' . $step) }}</span>
                    </li>
                @endforeach
            </ol>
            <div class="message-box"><h3>{{ __('messages.description') }}</h3><p class="message-text" dir="auto">{{ $ticket->description }}</p></div>
            <div class="message-box support-message"><h3>{{ __('messages.reply') }}</h3><p class="message-text" dir="auto">{{ $ticket->reply ?? __('messages.no_reply') }}</p></div>
            <div class="result-date">{{ __('messages.updated_at') }}: <span dir="ltr">{{ $ticket->updated_at->format('Y-m-d H:i') }}</span></div>
        </article>
    @endisset
</div>
@endsection
