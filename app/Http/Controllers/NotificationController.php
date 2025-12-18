<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            // safety, harusnya nggak kejadian karena route pakai middleware auth
            return redirect()->route('login');
        }

        // semua notifikasi user (paginate)
        $notifications = $user->notifications()
            ->latest()
            ->paginate(15);

        // JUMLAH unread -> buat badge icon lonceng
        $unreadCount = $user->unreadNotifications()->count();

        // URL sebelumnya (asal user sebelum buka /notifikasi)
        $backUrl = url()->previous();

        // Kalau previous masih di area /notifikasi (refresh, read-all, pagination),
        // fallback ke katalog (atau lu bisa ganti ke route lain kalau mau).
        if (
            $backUrl === url()->current()
            || Str::contains($backUrl, '/notifikasi')
        ) {
            $backUrl = route('catalog.user');
        }

        return view('notifications.index', [
            'notifications' => $notifications,
            'unreadCount'   => $unreadCount,
            'backUrl'       => $backUrl,
        ]);
    }

    public function markAllRead(Request $request)
    {
        $user = $request->user();

        if ($user) {
            $user->unreadNotifications->markAsRead();
        }

        // Tetap balik ke halaman notifikasi, biar user lihat status sudah ke-update
        return redirect()
            ->route('notifications.index')
            ->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
