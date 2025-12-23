<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Only authenticated users can access
    }

    /**
     * Display all notifications for the authenticated user.
     */
    public function index()
    {
        $user = Auth::user();

        $notifications = Notification::where('receiver_id', $user->userid)
            ->orderBy('created_at', 'desc')
            ->get();

        $unreadCount = $notifications->where('is_read', 0)->count();

        return view('notifications.index', compact('notifications', 'unreadCount'));
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead()
    {
        $user = Auth::user();

        Notification::where('receiver_id', $user->userid)
            ->where('is_read', 0)
            ->update(['is_read' => 1]);

        return redirect()->back()->with('status', 'All notifications marked as read.');
    }

    /**
     * REQUIRED: Route alias
     * Fixes: NotificationController::markAsRead does not exist
     */
    public function markAsRead()
    {
        return $this->markAllAsRead();
    }

    /**
     * Clear all notifications for the authenticated user.
     */
    public function clearAll()
    {
        $user = Auth::user();

        Notification::where('receiver_id', $user->userid)->delete();

        return redirect()->back()->with('status', 'All notifications cleared.');
    }

    /**
     * Delete a specific notification.
     */
    public function destroy(int $id)
    {
        $user = Auth::user();

        $notification = Notification::where('id', $id)
            ->where('receiver_id', $user->userid)
            ->firstOrFail();

        $notification->delete();

        return redirect()->back()->with('status', 'Notification deleted.');
    }

    /**
     * Helper to create a notification (optional)
     */
    public static function createNotification(
        string $receiverId,
        string $title,
        string $message,
        string $link = null
    ) {
        $userExists = \App\Models\User::where('userid', $receiverId)->exists();

        if (!$userExists) {
            throw new \Exception("Receiver ID {$receiverId} does not exist.");
        }

        Notification::create([
            'receiver_id' => $receiverId,
            'title'       => $title,
            'message'     => $message,
            'link'        => $link,
            'is_read'     => 0,
        ]);
    }
}
 