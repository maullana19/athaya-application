<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserNotificationController extends Controller
{
    public function show()
    {
        $filter = request('filter');
        $query = Auth::user()->notifications()->latest();

        if ($filter === 'unread') {
            $query->whereNull('read_at');
        }

        $notifications = $query->paginate(10);

        return view('user.notification.show', compact('notifications', 'filter'));
    }

    public function markAllRead()
    {
        Auth::user()->unreadNotifications->markAsRead();

        return redirect()->back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    }

    public function deleteNotification($id)
    {
        $user = Auth::user();

        // cari notifikasi milik user
        $notification = $user->notifications()->where('id', $id)->first();

        if ($notification) {
            $notification->delete();
        }

        return back()->with('success', 'Notifikasi berhasil dihapus.');
    }


    public function deleteAllNotifications()
    {
        $user = Auth::user();

        // hapus semua notifikasi user
        $user->notifications()->delete();

        return back()->with('success', 'Semua notifikasi berhasil dihapus.');
    }
}
