@extends('layouts.app')

@section('title', 'All reports')

@section('content')
<main class="cf-all-reports">
    <header class="cf-page-heading">
        <div>
            <p class="cf-eyebrow">{{ $canReview ? 'Facility management' : 'Reporting workspace' }}</p>
            <h1 class="cf-page-title">{{ $canReview ? 'Every concern, accounted for.' : 'All campus reports' }}</h1>
            <p class="cf-page-subtitle">{{ $canReview ? 'Review campus reports, update their status, and keep a reliable record.' : 'Browse reports submitted across campus and follow their latest status.' }}</p>
        </div>
        <span class="cf-heading-note">{{ now()->format('F j, Y') }}</span>
    </header>

    <section class="cf-stat-grid cf-admin-stats" aria-label="Concern queue totals">
        @foreach ([['Total reports', $counts['total'], 'All submitted concerns', '▤'], ['Pending', $counts['pending'], 'Awaiting review', '◷'], ['In progress', $counts['in_progress'], 'Currently being addressed', '↗'], ['Resolved', $counts['resolved'], 'Closed successfully', '✓']] as [$label, $value, $detail, $icon])
            <article class="cf-stat-card">
                <div class="cf-stat-top"><span>{{ $label }}</span><span class="cf-stat-icon" aria-hidden="true">{{ $icon }}</span></div>
                <div class="cf-stat-value">{{ str_pad((string) $value, 2, '0', STR_PAD_LEFT) }}</div>
                <div class="cf-stat-detail">{{ $detail }}</div>
            </article>
        @endforeach
    </section>

    <div class="cf-admin-grid cf-admin-grid-full">
        <section class="cf-panel cf-queue-panel">
            <div class="cf-section-head cf-queue-head">
                <div><h2 class="cf-section-title">Submitted reports</h2><p class="cf-section-copy">Search by concern, reporter, building, or reference number.</p></div>
                <span class="cf-queue-meta">{{ $concerns->total() }} total</span>
            </div>

            @php $reportsRoute = request()->routeIs('admin.concerns.index') ? 'admin.concerns.index' : 'all-reports'; @endphp
            <form action="{{ route($reportsRoute) }}" method="GET" class="cf-search-form">
                <input class="cf-control" id="q" name="q" type="search" value="{{ $search }}" placeholder="Search reports…" aria-label="Search reports">
                <select class="cf-control" id="status" name="status" aria-label="Filter by status">
                    <option value="">All statuses</option>
                    @foreach($statuses as $key => $label)<option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>@endforeach
                </select>
                <div class="cf-search-actions"><button class="cf-button cf-button-primary" type="submit">Search</button>@if($canReview)<a class="cf-button cf-button-outline" href="{{ route($reportsRoute) }}">Clear</a>@endif</div>
            </form>

            @if($concerns->isEmpty())
                <div class="cf-empty"><strong>No reports found</strong>Try another search or clear the filters.</div>
            @else
                <div class="cf-report-table-wrap">
                    <table class="cf-report-table cf-queue-table">
                        <thead><tr><th>Concern</th><th>Building / location</th><th>Status</th><th>Submitted</th></tr></thead>
                        <tbody>
                            @foreach($concerns as $concern)
                                @php $rowUrl = route('concerns.show', ['concern' => $concern, 'from' => 'all-reports']); @endphp
                                <tr class="cf-queue-row">
                                    <td><a href="{{ $rowUrl }}"><div class="cf-row-title">{{ $concern->title ?: $concern->category }}</div><div class="cf-row-subtitle">{{ $concern->reference_code }}@if($canReview) · {{ $concern->user->name }}@endif</div></a></td>
                                    <td><a href="{{ $rowUrl }}"><div class="cf-row-title">{{ $concern->building ?: 'Campus' }}</div><div class="cf-row-subtitle">{{ $concern->location }}</div></a></td>
                                    <td><a href="{{ $rowUrl }}">@include('partials.status-badge', ['concern' => $concern])</a></td>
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

    </div>
</main>
@endsection
