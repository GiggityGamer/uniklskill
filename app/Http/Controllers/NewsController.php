<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    /**
     * Display all news.
     */
    public function index()
    {
        $role = Auth::check() ? Auth::user()->role : 'guest';
        $news = News::orderBy('posted_at', 'desc')->paginate(5);
        return view('news.index', compact('news', 'role'));
    }

    /**
     * View a single news item.
     */
    public function show($id)
    {
        $news = News::findOrFail($id);
        $role = Auth::check() ? Auth::user()->role : 'guest';
        return view('news.view', compact('news', 'role'));
    }

    /**
     * Show the form to create news.
     */
    public function create()
    {
        return view('news.create');
    }

    /**
     * Store a new news item and notify all users.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $news = new News();
        $news->title = $request->title;
        $news->description = $request->description;
        $news->posted_at = now();

        // Handle image upload
        if ($request->hasFile('image')) {
            $news->image_path = $request->file('image')->store('news', 'public');
        }

        $news->save();

        // ✅ Notify all users
        $users = User::all();
        foreach ($users as $user) {
            if (!$user->userid) continue;

            Notification::create([
                'receiver_id' => $user->userid,
                'title'       => 'New Announcement',
                'message'     => "A new announcement '{$news->title}' has been posted.",
                'link'        => route('news.view', $news->news_id),
                'is_read'     => false,
            ]);
        }

        return redirect()->route('news.index')
                         ->with('success', 'News posted successfully and all users have been notified.');
    }

    /**
     * Show the form to edit news.
     */
    public function edit($id)
    {
        $news = News::findOrFail($id);
        return view('news.edit', compact('news'));
    }

    /**
     * Update existing news and notify all users.
     */
    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $news->title = $request->title;
        $news->description = $request->description;

        // Handle image upload
        if ($request->hasFile('image')) {
            if ($news->image_path && Storage::disk('public')->exists($news->image_path)) {
                Storage::disk('public')->delete($news->image_path);
            }
            $news->image_path = $request->file('image')->store('news', 'public');
        }

        $news->save();

        // ✅ Notify all users about the update
        $users = User::all();
        foreach ($users as $user) {
            if (!$user->userid) continue;

            Notification::create([
                'receiver_id' => $user->userid,
                'title'       => 'Announcement Updated',
                'message'     => "The announcement '{$news->title}' has been updated.",
                'link'        => route('news.view', $news->news_id),
                'is_read'     => false,
            ]);
        }

        return redirect()->route('news.view', $news->news_id)
                         ->with('success', 'News updated successfully and all users have been notified.');
    }

    /**
     * Delete news.
     */
    public function destroy($id)
    {
        $news = News::findOrFail($id);

        // Delete image if exists
        if ($news->image_path && Storage::disk('public')->exists($news->image_path)) {
            Storage::disk('public')->delete($news->image_path);
        }

        $news->delete();

        return redirect()->route('news.index')->with('success', 'News deleted successfully.');
    }
}
