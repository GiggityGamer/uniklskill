<?php

namespace App\Http\Controllers;

use App\Models\ClubActivity;
use App\Models\ActivityComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Show all comments for a given activity
     */
    public function index(ClubActivity $activity)
    {
        $activity->load('club');

        // Load comments with user relationship only
        $comments = $activity->comments()
            ->with('user')
            ->orderBy('comment_date', 'asc')
            ->get();

        return view('comments.index', [
            'activity' => $activity,
            'comments' => $comments,
        ]);
    }

    /**
     * Store a new comment
     */
    public function store(Request $request, ClubActivity $activity)
    {
        $request->validate([
            'comment' => 'required|string|max:1000',
            'image'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('comments', 'public')
            : null;

        ActivityComment::create([
            'activityid'   => $activity->activityid,
            'userid'       => $request->user()->userid,
            'comment'      => $request->comment,
            'comment_date' => now(),
            'image_path'   => $imagePath,
        ]);

        return redirect()->route('activities.comments.index', $activity)
                         ->with('success', 'Comment posted successfully.');
    }

    /**
     * Delete a comment (only by owner)
     */
    public function destroy(ActivityComment $comment)
    {
        $user = Auth::user();

        if ($user->userid !== $comment->userid) {
            abort(403, 'Unauthorized action.');
        }

        // Delete image if exists
        if ($comment->image_path) {
            \Storage::disk('public')->delete($comment->image_path);
        }

        $comment->delete();

        return back()->with('success', 'Comment deleted successfully.');
    }
}
