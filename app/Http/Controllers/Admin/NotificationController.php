<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
        return back()->with('toast', [
            'variant' => 'success',
            'title' => 'Notifikasi',
            'message' => 'Semua notifikasi telah ditandai sebagai dibaca.',
        ]);
    }

    public function destroyAll()
    {
        $user = Auth::user();

        // Hapus semua notifikasi
        $user->notifications->each->delete();

        return back()->with('toast', [
            'variant' => 'success',
            'title' => 'Notifikasi Dihapus',
            'message' => 'Semua notifikasi telah dihapus.',
        ]);
    }
}
