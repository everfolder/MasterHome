<?php

namespace App\Http\Controllers;

use App\Models\Notification;

class NotificationController extends Controller
{
    public static function notify($userId, $type, $message)
    {
        $n = new Notification();
        $n->user_id = $userId;
        $n->type = $type;
        $n->message = $message;
        $n->is_read = false;
        $n->save();
    }

    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('auth');
        }
        $notifications = Notification::where('user_id', auth()->id())->latest()->paginate(20);
        return view('pages.notifications', ['notifications' => $notifications]);
    }

    public function read($id)
    {
        if (!auth()->check()) {
            return redirect()->route('auth');
        }
        $n = Notification::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        $n->is_read = true;
        $n->save();
        return back();
    }

    public function readAll()
    {
        if (!auth()->check()) {
            return redirect()->route('auth');
        }
        Notification::where('user_id', auth()->id())->where('is_read', false)->update(['is_read' => true]);
        return back()->with('success', 'Все уведомления отмечены прочитанными');
    }
}
