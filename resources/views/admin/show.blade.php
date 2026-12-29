@extends('layouts.admin')
@section('title', __('messages.details'))
@section('content')
<div class="page-heading entrance">
    <a href="{{ url('/admin/tickets') }}" class="back-link"><span aria-hidden="true">‹</span> {{ __('messages.dashboard') }}</a>
    <div class="detail-heading"><div><p class="muted">{{ __('messages.ticket_id') }} #{{ $ticket->id }}</p><h1 dir="auto">{{ $ticket->subject }}</h1></div><span class="status status-{{ $ticket->status }}">{{ __('messages.' . $ticket->status) }}</span></div>
</div>
@if(session('success'))
    <div class="notice notice-success" role="status"><span class="notice-icon">✓</span><strong>{{ __('messages.updated') }}</strong></div>
@endif
@include('partials.errors')
<div class="detail-grid entrance delay-one">
    <div class="detail-main">
        <article class="panel request-panel">
            <h2>{{ __('messages.request') }}</h2>
            <div class="message-box"><div class="message-author"><span class="avatar">{{ mb_substr($ticket->customer_name, 0, 1) }}</span><div><strong dir="auto">{{ $ticket->customer_name }}</strong><small dir="ltr">{{ $ticket->created_at->format('Y-m-d H:i') }}</small></div></div><p class="message-text" dir="auto">{{ $ticket->description }}</p></div>
            <h3>{{ __('messages.attached_image') }}</h3>
            @if($ticket->image_path)
                <button type="button" class="attachment-button" data-image-open><img src="{{ url('/admin/tickets/' . $ticket->id . '/image') }}" alt="{{ __('messages.attached_image') }}"><span>{{ __('messages.view_image') }} ↗</span></button>
                <dialog class="image-dialog" data-image-dialog aria-label="{{ __('messages.attached_image') }}"><button type="button" class="icon-button dialog-close" data-image-close aria-label="{{ __('messages.close') }}">×</button><img src="{{ url('/admin/tickets/' . $ticket->id . '/image') }}" alt="{{ __('messages.attached_image') }}"></dialog>
            @else
                <p class="muted">{{ __('messages.no_image') }}</p>
            @endif
        </article>
        <article class="panel form-panel">
            <h2>{{ __('messages.reply') }}</h2>
            <form action="{{ url('/admin/tickets/' . $ticket->id) }}" method="POST" data-loading>
                @csrf
                @method('PUT')
                <div class="field"><label for="reply">{{ __('messages.reply') }}</label><textarea id="reply" name="reply" rows="5" maxlength="5000" placeholder="{{ __('messages.reply_placeholder') }}">{{ old('reply', $ticket->reply) }}</textarea></div>
                <div class="form-footer reply-footer">
                    <div class="field"><label for="status">{{ __('messages.status') }}</label><select id="status" name="status">
                        @foreach(['open', 'in_progress', 'closed'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $ticket->status) == $status)>{{ __('messages.' . $status) }}</option>
                        @endforeach
                    </select></div>
                    <button class="button primary-button" type="submit">{{ __('messages.save_changes') }}</button>
                </div>
            </form>
        </article>
    </div>
    <aside class="panel info-panel">
        <h2>{{ __('messages.customer') }}</h2>
        <div class="info-customer"><span class="avatar avatar-large">{{ mb_substr($ticket->customer_name, 0, 1) }}</span><strong dir="auto">{{ $ticket->customer_name }}</strong></div>
        <dl>
            <dt>{{ __('messages.email') }}</dt><dd dir="ltr">{{ $ticket->customer_email }}</dd>
            <dt>{{ __('messages.ticket_id') }}</dt><dd>#{{ $ticket->id }}</dd>
            <dt>{{ __('messages.created') }}</dt><dd dir="ltr">{{ $ticket->created_at->format('Y-m-d H:i') }}</dd>
            <dt>{{ __('messages.updated_at') }}</dt><dd dir="ltr">{{ $ticket->updated_at->format('Y-m-d H:i') }}</dd>
        </dl>
    </aside>
</div>
@endsection
