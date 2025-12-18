<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Halaman daftar notifikasi user.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Semua notifikasi user (pagination)
        $notifications = $user->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $unreadCount = $user->unreadNotifications()->count();

        return view('notifications.index', [
            'notifications' => $notifications,
            'unreadCount'   => $unreadCount,
            'user'          => $user,
        ]);
    }

    /**
     * Tandai semua notifikasi sebagai sudah dibaca.
     */
    public function markAllRead(Request $request)
    {
        $user = $request->user();

        $user->unreadNotifications->markAsRead();

        return redirect()
            ->route('notifications.index')
            ->with('status', 'notifications-read');
    }
}
