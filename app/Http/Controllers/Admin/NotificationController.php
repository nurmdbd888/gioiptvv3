<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = AdminNotification::latest()->paginate(30);
        return view('admin.notifications', compact('notifications'));
    }

    public function readAll()
    {
        AdminNotification::where('is_read', false)->update(['is_read' => true]);
        return back();
    }

    public function destroy(AdminNotification $notification)
    {
        $notification->delete();
        return back()->with('status', 'Notification deleted.');
    }

    public function destroyRead(Request $request)
    {
        AdminNotification::where('is_read', true)->delete();
        return back()->with('status', 'Read notifications cleared.');
    }
}
