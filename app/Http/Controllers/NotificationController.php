<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * Display paginated notifications for the authenticated user.
     */
    public function index(Request $request): View
    {
        $filter = $request->query('filter', 'all');
        $user = $request->user();

        $query = $user->notifications()->latest();

        if ($filter === 'unread') {
            $query->whereNull('read_at');
        }

        $notifications = $query->paginate(12)->withQueryString();
        $unreadCount = $user->unreadNotifications()->count();

        $view = $user->role === 'admin'
            ? 'admin.notifications.index'
            : 'reseller.notifications.index';

        return view($view, compact('notifications', 'unreadCount', 'filter'));
    }

    /**
     * Mark a single notification as read.
     */
    public function markAsRead(Request $request, string $id): RedirectResponse
    {
        $notification = $request->user()->notifications()->where('id', $id)->firstOrFail();
        $notification->markAsRead();

        return back()->with('status', 'Notification marked as read.');
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('status', 'All notifications marked as read.');
    }

    /**
     * Delete a single notification.
     */
    public function destroy(Request $request, string $id): RedirectResponse
    {
        $request->user()->notifications()->where('id', $id)->delete();

        return back()->with('status', 'Notification deleted.');
    }

    /**
     * Delete all read notifications.
     */
    public function destroyRead(Request $request): RedirectResponse
    {
        $request->user()->notifications()->whereNotNull('read_at')->delete();

        return back()->with('status', 'All read notifications deleted.');
    }
}
