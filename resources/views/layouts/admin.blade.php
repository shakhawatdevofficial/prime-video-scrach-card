<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Admin Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-primary: #00b24b;
            --color-primary-hover: #00c954;
            --color-secondary: #0075ff;
            --color-on-primary: #ffffff;
            --color-canvas: #141415;
            --color-surface: #2e3035;
            --color-surface-card: #1b1c1f;
            --color-hairline: #2d2f33;
            --color-ink: #f0f2f5;
            --color-muted: #9aa1b1;
            --color-faint: #53575f;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            min-height: 100%;
            width: 100%;
            background-color: var(--color-canvas);
            color: var(--color-ink);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        * {
            scrollbar-width: thin;
            scrollbar-color: #383b42 #141415;
        }

        *::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        *::-webkit-scrollbar-track {
            background: #141415;
        }

        *::-webkit-scrollbar-thumb {
            background-color: #383b42;
            border-radius: 999px;
        }

        *::-webkit-scrollbar-thumb:hover {
            background-color: #4b5563;
        }

        .admin-shell {
            display: flex;
            min-height: 100dvh;
            width: 100%;
        }

        /* Left Sidebar */
        .sidebar {
            width: 248px;
            flex-shrink: 0;
            background-color: var(--color-canvas);
            border-right: 1px solid var(--color-hairline);
            display: flex;
            flex-direction: column;
            padding: 18px 14px;
            position: sticky;
            top: 0;
            height: 100dvh;
            overflow-y: auto;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 10px 22px;
            border-bottom: 1px solid var(--color-hairline);
            margin-bottom: 18px;
            text-decoration: none;
            color: var(--color-ink);
        }

        .brand-logo {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background-color: var(--color-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-on-primary);
            flex-shrink: 0;
        }

        .brand-text {
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 0.02em;
        }

        .nav-section-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--color-faint);
            padding: 0 10px;
            margin-bottom: 8px;
        }

        .nav-list {
            display: flex;
            flex-direction: column;
            gap: 4px;
            list-style: none;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 12px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            color: var(--color-muted);
            transition: background-color 0.16s ease, color 0.16s ease;
        }

        .nav-link:hover {
            background-color: rgba(46, 48, 53, 0.55);
            color: var(--color-ink);
        }

        .nav-link.active {
            background-color: var(--color-surface);
            color: var(--color-ink);
            box-shadow: inset 3px 0 0 var(--color-primary);
        }

        .nav-link.active svg {
            color: var(--color-primary);
        }

        /* Main Area */
        .main-area {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        /* Top Navbar */
        .top-nav {
            height: 64px;
            background-color: var(--color-canvas);
            border-bottom: 1px solid var(--color-hairline);
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .top-nav-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .mobile-menu-btn {
            display: none;
            background: var(--color-surface);
            border: 1px solid var(--color-hairline);
            color: var(--color-ink);
            width: 36px;
            height: 36px;
            border-radius: 8px;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .page-title-bar {
            font-size: 16px;
            font-weight: 700;
            color: var(--color-ink);
        }

        .top-nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Dropdowns */
        .dropdown {
            position: relative;
        }

        .icon-btn {
            position: relative;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background-color: var(--color-surface);
            border: 1px solid var(--color-hairline);
            color: var(--color-ink);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .icon-btn:hover {
            background-color: #383b42;
        }

        .notif-dot {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background-color: var(--color-primary);
            border: 2px solid var(--color-surface);
        }

        .user-trigger {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 10px 4px 4px;
            border-radius: 10px;
            background-color: var(--color-surface);
            border: 1px solid var(--color-hairline);
            color: var(--color-ink);
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: background-color 0.15s ease;
        }

        .user-trigger:hover {
            background-color: #383b42;
        }

        .user-avatar {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background-color: var(--color-primary);
            color: var(--color-on-primary);
            font-size: 12px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            text-transform: uppercase;
        }

        .user-name {
            font-size: 13px;
            font-weight: 600;
            color: var(--color-ink);
        }

        .dropdown-menu {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            min-width: 220px;
            background-color: var(--color-surface-card);
            border: 1px solid var(--color-hairline);
            border-radius: 12px;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.6);
            padding: 6px;
            display: none;
            z-index: 50;
        }

        .dropdown-menu.open {
            display: block;
        }

        .notif-menu {
            width: 300px;
            padding: 0;
            overflow: hidden;
        }

        .notif-header {
            padding: 12px 14px;
            border-bottom: 1px solid var(--color-hairline);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 13px;
            font-weight: 700;
        }

        .notif-badge {
            font-size: 11px;
            font-weight: 700;
            background-color: rgba(0, 178, 75, 0.15);
            color: var(--color-primary);
            padding: 2px 8px;
            border-radius: 999px;
        }

        .notif-item {
            padding: 11px 14px;
            border-bottom: 1px solid var(--color-hairline);
            font-size: 12px;
            line-height: 1.4;
        }

        .notif-item:last-child {
            border-bottom: none;
        }

        .notif-item-title {
            font-weight: 600;
            color: var(--color-ink);
            margin-bottom: 2px;
        }

        .notif-item-time {
            font-size: 11px;
            color: var(--color-muted);
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 9px 12px;
            border: none;
            background: transparent;
            color: var(--color-ink);
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 8px;
            cursor: pointer;
            text-align: left;
            transition: background-color 0.14s ease;
        }

        .dropdown-item:hover {
            background-color: var(--color-surface);
        }

        .dropdown-divider {
            height: 1px;
            background-color: var(--color-hairline);
            margin: 6px 0;
        }

        .dropdown-item.danger {
            color: #f87171;
        }

        /* Content */
        .content-body {
            padding: 24px;
            flex: 1;
        }

        /* Shared Card & Form Helpers */
        .panel-card {
            background-color: var(--color-surface-card);
            border: 1px solid var(--color-hairline);
            border-radius: 16px;
            padding: 24px;
        }

        .alert-success {
            background: rgba(0, 178, 75, 0.12);
            border: 1px solid rgba(0, 178, 75, 0.35);
            color: #4ade80;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 18px;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #fca5a5;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 18px;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -260px;
                z-index: 40;
                transition: left 0.2s ease;
            }
            .sidebar.open {
                left: 0;
            }
            .mobile-menu-btn {
                display: inline-flex;
            }
            .user-name {
                display: none;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="admin-shell">
        <!-- Left Sidebar -->
        <aside class="sidebar" id="adminSidebar">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
                <div class="brand-logo" style="background-color: #00a8e1;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M8 5v14l11-7z" />
                    </svg>
                </div>
                <span class="brand-text">Admin Console</span>
            </a>

            <div class="nav-section-label">Menu</div>
            <ul class="nav-list">
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="7" height="9" x="3" y="3" rx="1" />
                            <rect width="7" height="5" x="14" y="3" rx="1" />
                            <rect width="7" height="9" x="14" y="12" rx="1" />
                            <rect width="7" height="5" x="3" y="16" rx="1" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                        <span>Resellers</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.coupons.index') }}" class="nav-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" />
                            <path d="M13 5v2" />
                            <path d="M13 17v2" />
                            <path d="M13 11v2" />
                        </svg>
                        <span>Coupons</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                            <path d="M3 6h18" />
                            <path d="M16 10a4 4 0 0 1-8 0" />
                        </svg>
                        <span>Orders</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.invoices.index') }}" class="nav-link {{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                            <line x1="16" x2="8" y1="13" y2="13" />
                            <line x1="16" x2="8" y1="17" y2="17" />
                        </svg>
                        <span>Invoices</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.statistics') }}" class="nav-link {{ request()->routeIs('admin.statistics') ? 'active' : '' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3v18h18" />
                            <path d="m19 9-5 5-4-4-3 3" />
                        </svg>
                        <span>Statistics</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.notifications.index') }}" class="nav-link {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
                            <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                        </svg>
                        <span>Notifications</span>
                    </a>
                </li>
            </ul>

            <div class="nav-section-label" style="margin-top: 20px;">Settings</div>
            <ul class="nav-list">
                <li>
                    <a href="{{ route('admin.settings.email') }}" class="nav-link {{ request()->routeIs('admin.settings.email*') ? 'active' : '' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="20" height="16" x="2" y="4" rx="2" />
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                        </svg>
                        <span>Mail Settings</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.settings.sms') }}" class="nav-link {{ request()->routeIs('admin.settings.sms*') ? 'active' : '' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                        </svg>
                        <span>SMS Settings</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.settings.general') }}" class="nav-link {{ request()->routeIs('admin.settings.general*') ? 'active' : '' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        <span>General Settings</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.docs') }}" class="nav-link {{ request()->routeIs('admin.docs') ? 'active' : '' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                        </svg>
                        <span>Docs</span>
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Main Area -->
        <div class="main-area">
            <!-- Top Navbar -->
            <header class="top-nav">
                <div class="top-nav-left">
                    <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle sidebar">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="4" x2="20" y1="12" y2="12" />
                            <line x1="4" x2="20" y1="6" y2="6" />
                            <line x1="4" x2="20" y1="18" y2="18" />
                        </svg>
                    </button>
                    <h1 class="page-title-bar">@yield('page_title', 'Dashboard')</h1>
                </div>

                <div class="top-nav-actions">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="icon-btn" title="View Live Website" aria-label="View Live Website" style="text-decoration: none;">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20" />
                            <path d="M2 12h20" />
                        </svg>
                    </a>

                    <!-- Notification Dropdown -->
                    @php
                        $adminNotifications = auth()->user()->notifications()->latest()->take(6)->get();
                        $unreadCount = auth()->user()->unreadNotifications()->count();
                    @endphp
                    <div class="dropdown" id="notifDropdown">
                        <button type="button" class="icon-btn" id="notifBtn" aria-label="Notifications">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
                                <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                            </svg>
                            @if ($unreadCount > 0)
                                <span class="notif-dot"></span>
                            @endif
                        </button>

                        <div class="dropdown-menu notif-menu" id="notifMenu">
                            <div class="notif-header">
                                <span>Notifications</span>
                                @if ($unreadCount > 0)
                                    <form action="{{ route('admin.notifications.read-all') }}" method="POST" style="margin: 0;">
                                        @csrf
                                        <button type="submit" style="background: none; border: none; color: var(--color-primary); font-size: 11px; font-weight: 700; cursor: pointer;">Mark all read</button>
                                    </form>
                                @else
                                    <span class="notif-badge">0 New</span>
                                @endif
                            </div>
                            @forelse ($adminNotifications as $notif)
                                @php
                                    $orderUrl = isset($notif->data['order_id']) ? route('admin.orders.show', $notif->data['order_id']) : route('admin.notifications.index');
                                @endphp
                                <a href="{{ $orderUrl }}" class="notif-item" style="display: block; text-decoration: none; color: inherit; {{ is_null($notif->read_at) ? 'background: rgba(0, 178, 75, 0.06);' : '' }}">
                                    <div class="notif-item-title">{{ $notif->data['order_code'] ?? 'New Order' }}</div>
                                    <div class="notif-item-time">{{ $notif->data['message'] ?? '' }} &middot; {{ $notif->created_at->diffForHumans() }}</div>
                                </a>
                            @empty
                                <div class="notif-item">
                                    <div class="notif-item-time">No notifications yet.</div>
                                </div>
                            @endforelse
                            <a href="{{ route('admin.notifications.index') }}" style="display: block; text-align: center; padding: 10px; font-size: 12px; font-weight: 700; color: var(--color-secondary); text-decoration: none; border-top: 1px solid var(--color-hairline);">
                                Show All Notifications &rarr;
                            </a>
                        </div>
                    </div>

                    <!-- User Dropdown -->
                    <div class="dropdown" id="userDropdown">
                        <button type="button" class="user-trigger" id="userBtn">
                            <span class="user-avatar">{{ substr(auth()->user()->name ?? 'A', 0, 1) }}</span>
                            <span class="user-name">{{ auth()->user()->name ?? 'Admin' }}</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div class="dropdown-menu" id="userMenu">
                            <a href="{{ route('admin.profile') }}" class="dropdown-item">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                                <span>My Profile</span>
                            </a>
                            <a href="{{ route('admin.password') }}" class="dropdown-item">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                </svg>
                                <span>Change Password</span>
                            </a>
                            <div class="dropdown-divider"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item danger">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                        <polyline points="16 17 21 12 16 7" />
                                        <line x1="21" x2="9" y1="12" y2="12" />
                                    </svg>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="content-body">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (function () {
            const notifBtn = document.getElementById('notifBtn');
            const notifMenu = document.getElementById('notifMenu');
            const userBtn = document.getElementById('userBtn');
            const userMenu = document.getElementById('userMenu');
            const mobileBtn = document.getElementById('mobileMenuBtn');
            const sidebar = document.getElementById('adminSidebar');

            function closeAll() {
                if (notifMenu) notifMenu.classList.remove('open');
                if (userMenu) userMenu.classList.remove('open');
            }

            if (notifBtn && notifMenu) {
                notifBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const isOpen = notifMenu.classList.contains('open');
                    closeAll();
                    if (!isOpen) notifMenu.classList.add('open');
                });
            }

            if (userBtn && userMenu) {
                userBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const isOpen = userMenu.classList.contains('open');
                    closeAll();
                    if (!isOpen) userMenu.classList.add('open');
                });
            }

            if (mobileBtn && sidebar) {
                mobileBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    sidebar.classList.toggle('open');
                });
            }

            document.addEventListener('click', function () {
                closeAll();
                if (sidebar) sidebar.classList.remove('open');
            });
        })();
    </script>
</body>
</html>
