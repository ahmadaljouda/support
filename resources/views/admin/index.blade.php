@extends('layouts.admin')
@section('title', __('messages.dashboard'))
@section('content')
@php
    $total = $tickets->count();
    $counts = ['open' => $tickets->where('status', 'open')->count(), 'in_progress' => $tickets->where('status', 'in_progress')->count(), 'closed' => $tickets->where('status', 'closed')->count()];
@endphp
<div class="page-heading admin-heading entrance">
    <h1>{{ __('messages.dashboard') }}</h1>
    <p>{{ __('messages.dashboard_intro') }}</p>
</div>
<section class="stats-grid entrance delay-one">
    <article class="stat-card"><div class="stat-top"><span>{{ __('messages.total') }}</span><span class="stat-icon" aria-hidden="true">▤</span></div><strong data-count="{{ $total }}">{{ $total }}</strong><div class="stat-accent"></div></article>
    @foreach($counts as $status => $count)
        <article class="stat-card stat-{{ $status }}"><div class="stat-top"><span>{{ __('messages.' . $status) }}</span><span class="stat-dot"></span></div><strong data-count="{{ $count }}">{{ $count }}</strong><div class="stat-accent"></div></article>
    @endforeach
</section>
<section class="panel chart-panel entrance delay-one">
    <h2>{{ __('messages.distribution') }}</h2>
    <div class="chart-content">
        <div class="chart-bars">
            @foreach($counts as $status => $count)
                <div class="chart-row">
                    <span>{{ __('messages.' . $status) }}</span>
                    <div class="bar-track"><div class="bar-fill bar-{{ $status }}" style="--bar-width: {{ $total ? $count / $total * 100 : 0 }}%"></div></div>
                    <strong>{{ $count }}</strong>
                </div>
            @endforeach
        </div>
        <div class="chart-summary"><strong>{{ $total ? round($counts['closed'] / $total * 100) : 0 }}%</strong><span>{{ __('messages.closed') }}</span></div>
    </div>
</section>
<section class="panel tickets-panel entrance delay-two" id="tickets">
    <div class="panel-heading table-heading">
        <h2>{{ __('messages.all_tickets') }}</h2>
        <div class="table-filters">
            <div class="search-control"><span aria-hidden="true">⌕</span><input type="search" id="ticket-search" placeholder="{{ __('messages.search_hint') }}" aria-label="{{ __('messages.search') }}"></div>
            <select id="status-filter" aria-label="{{ __('messages.status') }}">
                <option value="">{{ __('messages.all_statuses') }}</option>
                @foreach($counts as $status => $count)<option value="{{ $status }}">{{ __('messages.' . $status) }}</option>@endforeach
            </select>
        </div>
    </div>
    <div class="table-scroll">
        <table class="ticket-table" id="ticket-table">
            <thead><tr><th>{{ __('messages.ticket_id') }}</th><th>{{ __('messages.customer') }}</th><th>{{ __('messages.subject') }}</th><th>{{ __('messages.status') }}</th><th>{{ __('messages.date') }}</th><th>{{ __('messages.actions') }}</th></tr></thead>
            <tbody>
                @forelse($tickets as $ticket)
                    <tr data-ticket-row data-status="{{ $ticket->status }}">
                        <td class="ticket-number">#{{ $ticket->id }}</td>
                        <td><div class="table-customer"><span class="avatar" aria-hidden="true">{{ mb_substr($ticket->customer_name, 0, 1) }}</span><div><strong dir="auto">{{ $ticket->customer_name }}</strong><small dir="ltr">{{ $ticket->customer_email }}</small></div></div></td>
                        <td class="subject-cell" dir="auto">{{ $ticket->subject }}</td>
                        <td><span class="status status-{{ $ticket->status }}">{{ __('messages.' . $ticket->status) }}</span></td>
                        <td class="date-cell" dir="ltr">{{ $ticket->created_at->format('Y-m-d') }}</td>
                        <td><a class="button secondary-button small-button" href="{{ url('/admin/tickets/' . $ticket->id) }}">{{ __('messages.details') }} <span aria-hidden="true">↗</span></a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-state">{{ __('messages.no_tickets') }}</td></tr>
                @endforelse
                <tr id="no-matches" hidden><td colspan="6" class="empty-state">{{ __('messages.no_results') }}</td></tr>
            </tbody>
        </table>
    </div>
    <div class="table-footer" aria-live="polite">{{ __('messages.showing') }} <span id="visible-count">{{ $total }}</span> {{ __('messages.of') }} {{ $total }}</div>
</section>
@endsection
