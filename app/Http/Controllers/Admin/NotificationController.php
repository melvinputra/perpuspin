<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = Notification::where("user_id", auth()->id())
            ->latest()
            ->paginate(10);

        return view("admin.notifications.index", compact("notifications"));
    }

    public function markAsRead(Notification $notification)
    {
        $notification->markAsRead();

        return redirect()->back()->with("success", "Notifikasi berhasil ditandai sudah dibaca.");
    }

    public function markAllAsRead()
    {
        Notification::where("user_id", auth()->id())
            ->unread()
            ->update(["is_read" => true]);

        return redirect()->back()->with("success", "Semua notifikasi berhasil ditandai sudah dibaca.");
    }

    public function destroy(Notification $notification)
    {
        $notification->delete();

        return redirect()->back()->with("success", "Notifikasi berhasil dihapus.");
    }
}


