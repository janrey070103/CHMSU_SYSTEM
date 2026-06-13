<?php

namespace App\Http\Controllers\Notifications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Auth::user()->notifications()->orderBy('created_at', 'desc')->paginate(20);
        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead($id, NotificationService $service)
    {
        // Fetch using standard Laravel relationship
        $notification = Auth::user()->notifications()->findOrFail($id);

        $service->markAsRead($notification->id);

        $link = $notification->data['link'] ?? null;
        if ($link) {
            return redirect($link);
        }

        return back();
    }

    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
        return back()->with('success', 'All notifications marked as read.');
    }

    /**
     * AJAX endpoint: return unread notifications created after a given timestamp.
     * Used by the toast polling system.
     */
    public function poll(Request $request)
    {
        $since = $request->query('since');
        $query = Auth::user()->notifications()->whereNull('read_at');

        if ($since) {
            $query->where('created_at', '>', $since);
        }

        $notifications = $query->orderBy('created_at', 'asc')->limit(5)->get();

        return response()->json([
            'notifications' => $notifications->map(function ($n) {
                return [
                    'id' => $n->id,
                    'type' => $n->data['type'] ?? $n->type,
                    'message' => $n->data['message'] ?? '',
                    'link' => $n->data['link'] ?? '',
                    'created_at' => $n->created_at->toIso8601String(),
                ];
            }),
            'unread_count' => Auth::user()->unreadNotifications->count(),
        ]);
    }
}
