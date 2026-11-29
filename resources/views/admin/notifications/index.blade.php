@extends('layouts.admin')

@section('title', 'Notifications')
@section('page_title', 'Notifications')

@push('styles')
<style>
    .notif-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .filter-tabs {
        display: inline-flex;
        gap: 8px;
    }

    .tab-btn {
        height: 36px;
        padding: 0 14px;
        border-radius: 10px;
        background-color: var(--color-surface);
        border: 1px solid var(--color-hairline);
        color: var(--color-muted);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .tab-btn.active {
        background-color: var(--color-primary);
        border-color: var(--color-primary);
        color: var(--color-on-primary);
    }

    .notif-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .btn-secondary {
        height: 36px;
        padding: 0 14px;
        border: 1px solid var(--color-hairline);
        border-radius: 10px;
        background-color: var(--color-surface);
        color: var(--color-ink);
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-danger-outline {
        height: 36px;
        padding: 0 14px;
        border: 1px solid rgba(239, 68, 68, 0.35);
        border-radius: 10px;
        background-color: rgba(239, 68, 68, 0.1);
        color: #fca5a5;
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .notif-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .notif-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 16px;
        border-radius: 12px;
        background-color: var(--color-surface);
        border: 1px solid var(--color-hairline);
    }

    .notif-row.unread {
        border-left: 3px solid var(--color-primary);
    }

    .notif-row-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--color-ink);
        margin-bottom: 3px;
    }

    .notif-row-meta {
        font-size: 12px;
        color: var(--color-muted);
    }

    .row-btns {
        display: inline-flex;
        gap: 8px;
    }
</style>
@endpush

@section('content')
    @if (session('status'))
        <div class="alert-success">{{ session('status') }}</div>
    @endif

    <div class="panel-card">
        <div class="notif-toolbar">
            <div class="filter-tabs">
                <a href="{{ route('admin.notifications.index', ['filter' => 'all']) }}" class="tab-btn {{ $filter !== 'unread' ? 'active' : '' }}">All</a>
                <a href="{{ route('admin.notifications.index', ['filter' => 'unread']) }}" class="tab-btn {{ $filter === 'unread' ? 'active' : '' }}">Unread ({{ $unreadCount }})</a>
            </div>

            <div class="notif-actions">
                @if ($unreadCount > 0)
                    <form action="{{ route('admin.notifications.read-all') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-secondary">Mark All as Read</button>
                    </form>
                @endif

                <form action="{{ route('admin.notifications.clear-read') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger-outline">Delete Read</button>
                </form>
            </div>
        </div>

        <div class="notif-list">
            @forelse ($notifications as $notif)
                <div class="notif-row {{ is_null($notif->read_at) ? 'unread' : '' }}">
                    <div>
                        @if (isset($notif->data['order_id']))
                            <a href="{{ route('admin.orders.show', $notif->data['order_id']) }}" class="notif-row-title" style="display: inline-block; text-decoration: none; color: var(--color-ink);">
                                {{ $notif->data['order_code'] ?? 'Notification' }} &rarr;
                            </a>
                        @else
                            <div class="notif-row-title">{{ $notif->data['order_code'] ?? 'Notification' }}</div>
                        @endif
                        <div class="notif-row-meta">{{ $notif->data['message'] ?? '' }} &middot; {{ $notif->created_at->diffForHumans() }}</div>
                    </div>

                    <div class="row-btns">
                        @if (is_null($notif->read_at))
                            <form action="{{ route('admin.notifications.read', $notif->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn-secondary">Mark as Read</button>
                            </form>
                        @endif

                        <form action="{{ route('admin.notifications.destroy', $notif->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger-outline">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <div style="text-align: center; color: var(--color-muted); padding: 28px; font-size: 13px;">
                    No notifications found.
                </div>
            @endforelse
        </div>
    </div>
@endsection
