@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<main class="cf-notifications">
    <header class="cf-page-heading">
        <div>
            <p class="cf-eyebrow">Reporting workspace</p>
            <h1 class="cf-page-title">Notifications</h1>
            <p class="cf-page-subtitle">Updates about submitted reports and campus concerns.</p>
        </div>
    </header>

    <section class="cf-panel cf-queue-panel">
        <div class="cf-section-head">
            <div>
                <h2 class="cf-section-title">Recent activity</h2>
                <p class="cf-section-copy">Select a notification to open its report.</p>
            </div>
            <span class="cf-queue-meta">{{ $notifications->total() }} total</span>
        </div>

        @if($notifications->isEmpty())
            <div class="cf-empty"><strong>No notifications yet</strong>New report activity will appear here.</div>
        @else
            <div class="cf-report-table-wrap">
                <table class="cf-report-table">
                    <thead><tr><th>Notification</th><th>Concern</th><th>Building</th><th>Status</th><th>Received</th><th>Action</th></tr></thead>
                    <tbody>
                        @foreach($notifications as $notification)
                            @php
                                $notificationData = $notification->data;
                                $notificationStatus = $notificationData['status'] ?? 'pending';
                            @endphp
                            <tr @class(['cf-notification-row', 'is-unread' => ! $notification->read_at])>
                                <td>
                                    <div class="cf-row-title">{{ $notificationData['heading'] ?? 'Report update' }}</div>
                                    <div class="cf-row-subtitle">{{ $notificationData['message'] ?? 'There is an update to a campus report.' }}</div>
                                </td>
                                <td>
                                    <div class="cf-row-title">{{ $notificationData['concern_title'] ?? 'Campus concern' }}</div>
                                    <div class="cf-row-subtitle">{{ $notificationData['reference_code'] ?? '' }}</div>
                                </td>
                                <td>
                                    <div class="cf-row-title">{{ $notificationData['building'] ?? 'Campus' }}</div>
                                    <div class="cf-row-subtitle">{{ $notificationData['location'] ?? 'Campus location' }}</div>
                                </td>
                                <td><span @class(['cf-status-badge', 'cf-status-pending' => $notificationStatus === 'pending', 'cf-status-in_progress' => $notificationStatus === 'in_progress', 'cf-status-resolved' => $notificationStatus === 'resolved'])>{{ $notificationData['status_label'] ?? 'Pending' }}</span></td>
                                <td class="cf-notification-timestamp"><time datetime="{{ $notification->created_at->toIso8601String() }}">{{ $notification->created_at->format('M j, Y · g:i A') }}</time></td>
                                <td>
                                    <form action="{{ route('notifications.open', $notification) }}" method="POST">
                                        @csrf
                                        <button class="cf-button cf-button-outline" type="submit">Open report</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($notifications->hasPages())
                <div class="cf-pagination"><span>Page {{ $notifications->currentPage() }} of {{ $notifications->lastPage() }}</span><div class="cf-pagination-links">{{ $notifications->links() }}</div></div>
            @endif
        @endif
    </section>
</main>
@endsection
