@extends('layouts.app')

@section('title', 'My reports')

@section('content')
<main class="cf-my-reports">
    <header class="cf-page-heading">
        <div>
            <p class="cf-eyebrow">Reporting workspace</p>
            <h1 class="cf-page-title">My reports</h1>
            <p class="cf-page-subtitle">Track the concerns you’ve submitted and see the latest updates.</p>
        </div>
        <a href="{{ route('concerns.create') }}" class="cf-button cf-button-primary">+ Report a concern</a>
    </header>

    <section class="cf-stat-grid cf-admin-stats" aria-label="My report totals">
        @foreach ([['Total reports', $counts['total'], 'All your submissions', '▤'], ['Pending', $counts['pending'], 'Awaiting review', '◷'], ['In progress', $counts['in_progress'], 'Currently being addressed', '↗'], ['Resolved', $counts['resolved'], 'Closed successfully', '✓']] as [$label, $value, $detail, $icon])
            <article class="cf-stat-card">
                <div class="cf-stat-top"><span>{{ $label }}</span><span class="cf-stat-icon" aria-hidden="true">{{ $icon }}</span></div>
                <div class="cf-stat-value">{{ str_pad((string) $value, 2, '0', STR_PAD_LEFT) }}</div>
                <div class="cf-stat-detail">{{ $detail }}</div>
            </article>
        @endforeach
    </section>

    <div class="cf-admin-grid">
        <section class="cf-panel cf-queue-panel">
            <div class="cf-section-head cf-queue-head">
                <div><h2 class="cf-section-title">Your submissions</h2><p class="cf-section-copy">Search by concern, location, category, or reference number.</p></div>
                <span class="cf-queue-meta">{{ $concerns->total() }} total</span>
            </div>

            <form action="{{ route('my-reports') }}" method="GET" class="cf-search-form">
                <input class="cf-control" id="q" name="q" type="search" value="{{ $search }}" placeholder="Search my reports…" aria-label="Search my reports">
                <select class="cf-control" id="status" name="status" aria-label="Filter by status">
                    <option value="">All statuses</option>
                    @foreach($statuses as $key => $label)<option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>@endforeach
                </select>
                <div class="cf-search-actions"><button class="cf-button cf-button-primary" type="submit">Search</button><a class="cf-button cf-button-outline" href="{{ route('my-reports') }}">Clear</a></div>
            </form>

            @if($concerns->isEmpty())
                <div class="cf-empty"><strong>{{ $search || $status ? 'No reports match these filters' : 'No reports yet' }}</strong>{{ $search || $status ? 'Try another search or clear the filters.' : 'Your submitted concerns will appear here with their current status.' }}</div>
            @else
                <div class="cf-report-table-wrap">
                    <table class="cf-report-table cf-queue-table">
                        <thead><tr><th>Concern</th><th>Building / location</th><th>Status</th><th>Submitted</th></tr></thead>
                        <tbody>
                            @foreach($concerns as $concern)
                                @php $rowUrl = route('my-reports', array_merge(request()->query(), ['selected' => $concern->id])); @endphp
                                <tr @class(['cf-queue-row', 'is-selected' => $selectedConcern?->id === $concern->id])>
                                    <td><a href="{{ $rowUrl }}"><div class="cf-row-title">{{ $concern->title ?: $concern->category }}</div><div class="cf-row-subtitle">{{ $concern->reference_code }} · {{ $concern->category }}</div></a></td>
                                    <td><a href="{{ $rowUrl }}"><div class="cf-row-title">{{ $concern->building ?: 'Campus' }}</div><div class="cf-row-subtitle">{{ $concern->location }}</div></a></td>
                                    <td>@include('partials.status-badge', ['concern' => $concern])</td>
                                    <td class="cf-report-timestamp"><time datetime="{{ $concern->created_at->toIso8601String() }}">{{ $concern->created_at->format('M j, Y · g:i A') }}</time></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($concerns->hasPages())
                    <div class="cf-pagination"><span>Page {{ $concerns->currentPage() }} of {{ $concerns->lastPage() }}</span><div class="cf-pagination-links">{{ $concerns->links() }}</div></div>
                @endif
            @endif
        </section>

        <aside class="cf-panel cf-detail-panel" aria-label="Selected report details">
            @if($selectedConcern)
                <div class="cf-detail-head">
                    <div class="cf-detail-ref">{{ $selectedConcern->reference_code }}</div>
                    <h2 class="cf-detail-title">{{ $selectedConcern->title ?: $selectedConcern->category }}</h2>
                    <p class="cf-detail-category">{{ $selectedConcern->category }} · {{ $selectedConcern->created_at->format('M j, Y · g:i A') }}</p>
                    <div class="cf-detail-status">@include('partials.status-badge', ['concern' => $selectedConcern])</div>
                </div>
                <div class="cf-detail-body cf-my-report-body">
                    <section class="cf-detail-section">
                        <p class="cf-detail-label">Location</p>
                        <p class="cf-detail-value">{{ $selectedConcern->building ?: 'Campus' }} · {{ $selectedConcern->location }}</p>
                        <p class="cf-detail-label cf-detail-label-spaced">Description</p>
                        <p class="cf-detail-value cf-detail-desc">{{ Str::limit($selectedConcern->description, 260) }}</p>
                        @if($selectedConcern->admin_note)
                            <p class="cf-detail-label cf-detail-label-spaced">Reviewer update</p>
                            <p class="cf-detail-value cf-detail-desc">{{ Str::limit($selectedConcern->admin_note, 220) }}</p>
                        @endif
                    </section>
                    <section class="cf-detail-section">
                        <p class="cf-detail-label">Status progress</p>
                        @php
                            $steps = ['pending' => 'Submitted', 'in_progress' => 'In progress', 'resolved' => 'Resolved'];
                            $activeStep = array_search($selectedConcern->status, array_keys($steps), true);
                        @endphp
                        <div class="cf-progress">
                            @foreach($steps as $key => $label)
                                @php $stepIndex = array_search($key, array_keys($steps), true); $isReached = $activeStep !== false && $stepIndex <= $activeStep; @endphp
                                <div @class(['cf-progress-step', 'is-reached' => $isReached])><span></span><small>{{ $label }}</small></div>
                            @endforeach
                        </div>
                        <a href="{{ route('concerns.show', $selectedConcern) }}" class="cf-button cf-button-outline cf-detail-open">Open full report</a>
                    </section>
                </div>
            @else
                <div class="cf-detail-empty">Select one of your reports to see its status and latest update.</div>
            @endif
        </aside>
    </div>
</main>
@endsection
