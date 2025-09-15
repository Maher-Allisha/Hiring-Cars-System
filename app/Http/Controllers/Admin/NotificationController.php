<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    protected $notifications ;

    public function __construct()
    {

    }

    public function index()
    {
        $notifications = Notification::query()->where('is_read', false) ->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.layouts.partials.notifications', compact('notifications'));
    }

    public function del($id)
    {
        Notification::query()->find($id)->delete();
        return redirect()->route('dashboard.notifications.index')->with('success', 'تم حذف الاشعار بنجاح');
    }

    public function getLatestNotifications()
    {
        $notifications = Notification::query()
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return response()->json($notifications);
    }
}
