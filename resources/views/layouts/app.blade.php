<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        (function () {
            const logoutMarker = 'campusfix:logged-out';

            function hasLogoutMarker() {
                try {
                    return sessionStorage.getItem(logoutMarker) === '1';
                } catch (_) {
                    return false;
                }
            }

            function revalidateHistoryPage() {
                document.documentElement.style.visibility = 'hidden';
                window.location.reload();
            }

            document.addEventListener('submit', function (event) {
                if (event.target instanceof HTMLFormElement && event.target.hasAttribute('data-cf-logout-form')) {
                    try {
                        sessionStorage.setItem(logoutMarker, '1');
                    } catch (_) {}
                }
            });

            document.addEventListener('DOMContentLoaded', function () {
                if (document.body.hasAttribute('data-cf-authenticated')) {
                    try {
                        sessionStorage.removeItem(logoutMarker);
                    } catch (_) {}
                }
            });

            const navigation = performance.getEntriesByType('navigation')[0];

            if (navigation && navigation.type === 'back_forward') {
                revalidateHistoryPage();
                return;
            }

            window.addEventListener('pageshow', function (event) {
                if (document.body.hasAttribute('data-cf-authenticated') && hasLogoutMarker()) {
                    document.documentElement.style.visibility = 'hidden';
                    window.location.replace(document.body.dataset.cfLogin);
                    return;
                }

                if (event.persisted) {
                    revalidateHistoryPage();
                }
            });
        })();
    </script>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>@yield('title', 'CampusFix') · CampusFix</title>
    <link rel="stylesheet" href="{{ asset('css/campusfix.css') }}">
    <link rel="stylesheet" href="{{ asset('css/campusfix-ui.css') }}?v={{ filemtime(public_path('css/campusfix-ui.css')) }}">
    <style>
        :root { color-scheme: light; }
        body { font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
    </style>
    @stack('head')
</head>
<body class="min-h-screen antialiased" @if(auth()->check()) data-cf-authenticated data-cf-login="{{ route('login') }}" @endif>
    @hasSection('standalone')
        @yield('standalone')
    @elseif(auth()->check())
        @php
            $portalTitle = auth()->user()->isStaff()
                ? 'CampusFix administration'
                : (auth()->user()->role === 'faculty' ? 'Faculty portal' : 'Student portal');
        @endphp
        <div class="cf-app-shell">
            <aside class="cf-sidebar">
                <div class="cf-sidebar-header">
                <a href="{{ route('home') }}" class="cf-brand" aria-label="CampusFix home">
                    <span class="cf-brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3.5 20V8.5L12 4l8.5 4.5V20M7.5 20v-6h9v6M8 9.5h.01M16 9.5h.01" /></svg>
                    </span>
                    <span class="cf-brand-copy"><span class="cf-brand-name">CampusFix</span><span class="cf-brand-tagline">Campus care, connected</span></span>
                </a>
                <header class="cf-topbar">
                    <div>
                        <div class="cf-topbar-label">{{ $portalTitle }}</div>
                        <div class="cf-topbar-subtitle">Campus facility concern reporting</div>
                    </div>
                    <div class="cf-topbar-account">
                        <span class="cf-role-pill">{{ auth()->user()->role }}</span>
                        @if(auth()->user()->hasVerifiedEmail())
                            @php
                                $topbarNotifications = auth()->user()->notifications()->latest()->limit(3)->get();
                                $unreadNotificationCount = auth()->user()->unreadNotifications()->count();
                            @endphp
                            <details class="cf-notification-menu">
                                <summary class="cf-notification-trigger" aria-label="Notifications, {{ $unreadNotificationCount }} unread">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/></svg>
                                    @if($unreadNotificationCount > 0)<span class="cf-notification-count">{{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}</span>@endif
                                </summary>
                                <div class="cf-notification-dropdown">
                                    <div class="cf-notification-dropdown-head">
                                        <strong>Notifications</strong>
                                        <span>{{ $unreadNotificationCount }} unread</span>
                                    </div>
                                    <div class="cf-notification-list">
                                        @forelse($topbarNotifications as $notification)
                                            <form action="{{ route('notifications.open', $notification) }}" method="POST">
                                                @csrf
                                                <button class="cf-notification-item{{ $notification->read_at ? '' : ' is-unread' }}" type="submit">
                                                    <span class="cf-notification-dot" aria-hidden="true"></span>
                                                    <span class="cf-notification-item-copy">
                                                        <strong>{{ $notification->data['heading'] ?? 'Report update' }}</strong>
                                                        <span>{{ $notification->data['message'] ?? 'There is an update to a campus report.' }}</span>
                                                        <small>{{ $notification->data['reference_code'] ?? 'CampusFix report' }} · {{ $notification->data['building'] ?? 'Campus' }} · {{ $notification->data['status_label'] ?? 'Pending' }}</small>
                                                        <time datetime="{{ $notification->created_at->toIso8601String() }}">{{ $notification->created_at->format('M j, g:i A') }}</time>
                                                    </span>
                                                </button>
                                            </form>
                                        @empty
                                            <p class="cf-notification-empty">No notifications yet.</p>
                                        @endforelse
                                    </div>
                                    <div class="cf-notification-dropdown-footer">
                                        <a class="cf-button cf-button-primary" href="{{ route('notifications.index') }}">See all notifications</a>
                                    </div>
                                </div>
                            </details>
                        @endif
                        <span class="cf-avatar cf-desktop-avatar" aria-hidden="true">{{ Str::upper(Str::substr(auth()->user()->name, 0, 1)) }}</span>
                        <details class="cf-profile-menu">
                            <summary class="cf-avatar cf-profile-trigger" aria-label="Open profile menu for {{ auth()->user()->name }}">
                                {{ Str::upper(Str::substr(auth()->user()->name, 0, 1)) }}
                            </summary>
                            <div class="cf-profile-dropdown">
                                <a class="cf-profile-menu-item" href="{{ route('settings.index') }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1a1.7 1.7 0 0 1-2.4 2.4l-.1-.1a1.7 1.7 0 0 0-2.9 1.2v.2a1.7 1.7 0 0 1-3.4 0v-.2a1.7 1.7 0 0 0-2.9-1.2l-.1.1a1.7 1.7 0 0 1-2.4-2.4l.1-.1a1.7 1.7 0 0 0-1.2-2.9H4a1.7 1.7 0 0 1 0-3.4h.2a1.7 1.7 0 0 0 1.2-2.9l-.1-.1a1.7 1.7 0 0 1 2.4-2.4l.1.1a1.7 1.7 0 0 0 2.9-1.2V2a1.7 1.7 0 0 1 3.4 0v.2a1.7 1.7 0 0 0 2.9 1.2l.1-.1a1.7 1.7 0 0 1 2.4 2.4l-.1.1a1.7 1.7 0 0 0 1.2 2.9h.2a1.7 1.7 0 0 1 0 3.4h-.2a1.7 1.7 0 0 0-1.2 2.9Z"/></svg>
                                    Settings
                                </a>
                                <form action="{{ route('logout') }}" method="POST" data-cf-logout-form>
                                    @csrf
                                    <button class="cf-profile-menu-item" type="submit">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 5H5v14h5M14 8l4 4-4 4M8 12h10"/></svg>
                                        Sign out
                                    </button>
                                </form>
                            </div>
                        </details>
                        <span class="cf-account-copy"><span class="cf-account-name">{{ auth()->user()->name }}</span><span class="cf-account-type">CampusFix account</span></span>
                    </div>
                </header>
                </div>

                <div class="cf-sidebar-body">
                    @if(auth()->user()->canSubmitConcerns())
                        <section class="cf-nav-section">
                            <p class="cf-nav-label">Reporting workspace</p>
                            <nav class="cf-nav" aria-label="Reporting navigation">
                                <a href="{{ route('dashboard') }}" @class(['cf-nav-link', 'is-active' => request()->routeIs('dashboard')]) @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="6" height="6" rx="1"/><rect x="14" y="4" width="6" height="6" rx="1"/><rect x="4" y="14" width="6" height="6" rx="1"/><rect x="14" y="14" width="6" height="6" rx="1"/></svg>
                                    Overview
                                </a>
                                <a href="{{ route('concerns.create') }}" @class(['cf-nav-link', 'is-active' => request()->routeIs('concerns.create')]) @if(request()->routeIs('concerns.create')) aria-current="page" @endif>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                                    Report a concern
                                </a>
                                <a href="{{ route('my-reports') }}" @class(['cf-nav-link', 'is-active' => request()->routeIs('my-reports')]) @if(request()->routeIs('my-reports')) aria-current="page" @endif>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M7 4.5h7l4 4V20H7a2 2 0 0 1-2-2V6.5a2 2 0 0 1 2-2Z"/><path d="M14 5v4h4M8.5 13h7M8.5 16h5"/></svg>
                                    My reports
                                </a>
                            </nav>
                        </section>
                    @endif

                    @if(auth()->user()->canSubmitConcerns())
                        <section class="cf-nav-section">
                            <p class="cf-nav-label">{{ auth()->user()->canReviewConcerns() ? 'Review workspace' : 'Reports workspace' }}</p>
                            <nav class="cf-nav" aria-label="Review navigation">
                                <a href="{{ auth()->user()->isStaff() ? route('admin.concerns.index') : route('all-reports') }}" @class(['cf-nav-link', 'is-active' => request()->routeIs('all-reports', 'admin.concerns.*')]) @if(request()->routeIs('all-reports', 'admin.concerns.*')) aria-current="page" @endif>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M5 5h14v14H5zM8 9h8M8 12h8M8 15h5"/></svg>
                                    All reports
                                </a>
                            </nav>
                        </section>
                    @endif

                    @if(auth()->user()->isStaff())
                        <section class="cf-nav-section">
                            <p class="cf-nav-label">Staff tools</p>
                            <nav class="cf-nav" aria-label="Staff tools">
                                <a href="{{ route('admin.faculty.index') }}" @class(['cf-nav-link', 'is-active' => request()->routeIs('admin.faculty.*')]) @if(request()->routeIs('admin.faculty.*')) aria-current="page" @endif>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M3.5 20v-1.5A5.5 5.5 0 0 1 9 13h1M17 11v8M13 15h8"/></svg>
                                    Faculty accounts
                                </a>
                            </nav>
                        </section>
                    @endif
                </div>

                <div class="cf-sidebar-spacer"></div>
                <div class="cf-sidebar-tip">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3.8a6.2 6.2 0 0 0-3.8 11.1c.7.5 1.2 1.2 1.3 2h5c.1-.8.6-1.5 1.3-2A6.2 6.2 0 0 0 12 3.8Z"/><path d="M9.8 20h4.4M10 17h4M12 1.8v1.5"/></svg>
                    <strong>Small reports. Meaningful change.</strong>
                    <p>Help keep shared campus spaces safe and working.</p>
                </div>
                <a href="{{ route('settings.index') }}" @class(['cf-sidebar-settings', 'is-active' => request()->routeIs('settings.*')]) @if(request()->routeIs('settings.*')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1a1.7 1.7 0 0 1-2.4 2.4l-.1-.1a1.7 1.7 0 0 0-2.9 1.2v.2a1.7 1.7 0 0 1-3.4 0v-.2a1.7 1.7 0 0 0-2.9-1.2l-.1.1a1.7 1.7 0 0 1-2.4-2.4l.1-.1a1.7 1.7 0 0 0-1.2-2.9H4a1.7 1.7 0 0 1 0-3.4h.2a1.7 1.7 0 0 0 1.2-2.9l-.1-.1a1.7 1.7 0 0 1 2.4-2.4l.1.1a1.7 1.7 0 0 0 2.9-1.2V2a1.7 1.7 0 0 1 3.4 0v.2a1.7 1.7 0 0 0 2.9 1.2l.1-.1a1.7 1.7 0 0 1 2.4 2.4l-.1.1a1.7 1.7 0 0 0 1.2 2.9h.2a1.7 1.7 0 0 1 0 3.4h-.2a1.7 1.7 0 0 0-1.2 2.9Z"/></svg>
                    Settings
                </a>
                <form action="{{ route('logout') }}" method="POST" data-cf-logout-form>
                    @csrf
                    <button class="cf-sidebar-signout" type="submit">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10 5H5v14h5M14 8l4 4-4 4M8 12h10"/></svg>
                        Sign out
                    </button>
                </form>
            </aside>

            <div class="cf-main-shell">
                @if(session('success'))
                    <div class="cf-flash" role="status">{{ session('success') }}</div>
                @endif

                <div class="cf-page-wrap @if(request()->routeIs('verification.notice')) cf-page-wrap-centered @endif">
                    @yield('content')
                </div>
                <footer class="cf-footer">CampusFix · A clearer way to care for campus spaces.</footer>
            </div>
        </div>
    @else
        <header class="cf-public-header">
                <a href="{{ route('home') }}" class="cf-brand" aria-label="CampusFix home">
                <span class="cf-brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3.5 20V8.5L12 4l8.5 4.5V20M7.5 20v-6h9v6M8 9.5h.01M16 9.5h.01" /></svg></span>
                <span class="cf-brand-copy"><span class="cf-brand-name">CampusFix</span><span class="cf-brand-tagline">Campus care, connected</span></span>
            </a>
            <nav class="cf-public-nav" aria-label="Main navigation">
                <a href="{{ route('login') }}" class="cf-public-link">Sign in</a>
                <a href="{{ route('register') }}" class="cf-public-link cf-public-link-primary">Create account</a>
            </nav>
        </header>
        @if(session('success'))
            <div class="cf-flash" role="status">{{ session('success') }}</div>
        @endif
        @yield('content')
        <footer class="cf-public-footer">CampusFix · A clearer way to care for campus spaces.</footer>
    @endif
    <script src="{{ asset('js/password-toggle.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
