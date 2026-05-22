<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Full notifications page — marks all as read on open.
     */
    public function index(Request $request)
    {
        $notifications = $request->user()->notifications()->latest()->paginate(20);

        // Mark all as read when viewing the full list
        $request->user()->unreadNotifications->markAsRead();

        return view('notifications.index', compact('notifications'));
    }

    /**
     * Mark all unread notifications as read (called from bell dropdown).
     */
    public function markAllRead(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'All notifications marked as read.');
    }

    /**
     * Mark a single notification as read and redirect to its action URL.
     */
    public function markRead(Request $request, string $id)
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        $url = $notification->data['action_url'] ?? '/';

        return redirect($url);
    }
}