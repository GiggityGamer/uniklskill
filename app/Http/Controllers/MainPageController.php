<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; // Import Carbon for date formatting

class MainPageController extends Controller
{
    public function index()
    {
        // Fetch session data
        $currentName = session('name', 'Guest');
        $currentId = session('userid', 0);
        $currentRole = session('role', 'Guest');

        // Initialize notification variables
        $notifications = [];
        $unreadCount = 0;

        // Fetch notifications and unread count if user is logged in
        if ($currentId > 0) {
            // Fetch last 10 notifications
            $notifications = DB::table('notifications_db')
                ->where('receiver_id', $currentId)
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            // Count unread notifications
            $unreadCount = DB::table('notifications_db')
                ->where('receiver_id', $currentId)
                ->where('is_read', 0)
                ->count();
        }

        // Fetch the last 10 announcements from the news_db table
        $announcements = DB::table('news_db')
            ->orderBy('posted_at', 'desc')
            ->limit(10)
            ->get();

        // Format the posted_at time for each announcement
        foreach ($announcements as $announcement) {
            // Use Carbon to format the posted_at date
            $announcement->time_ago = Carbon::parse($announcement->posted_at)->diffForHumans();
        }

        // Return the main page view with necessary data
        return view('mainpage.index', compact('currentName', 'currentId', 'currentRole', 'notifications', 'unreadCount', 'announcements'));
    }
}
