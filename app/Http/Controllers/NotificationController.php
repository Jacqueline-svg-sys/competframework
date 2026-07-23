<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
    /**
     * Full notifications page — marks all as read on open.
     * Admins see all notifications across all users.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            $notifications = DatabaseNotification::latest()->paginate(20);
            // Mark only the admin's own unread notifications as read
            $user->unreadNotifications->markAsRead();
        } else {
            $notifications = $user->notifications()->latest()->paginate(20);
            $user->unreadNotifications->markAsRead();
        }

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
     * Admins can mark any notification; others can only mark their own.
     */
    public function markRead(Request $request, string $id)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            $notification = DatabaseNotification::findOrFail($id);
        } else {
            $notification = $user->notifications()->findOrFail($id);
        }

        $notification->markAsRead();

        $url = $notification->data['action_url'] ?? '/';

        return redirect($url);
    }
}