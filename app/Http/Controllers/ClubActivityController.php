<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\ClubActivity;
use App\Models\ClubMembership;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ClubActivityController extends Controller
{
    /**
     * Show the form to create a new activity or announcement.
     * Only accessible by club advisors of this club.
     */
    public function create(Club $club)
    {
        $user = Auth::user();

        if (!$user || !$user->advisedClubs()->where('clubid', $club->clubid)->exists()) {
            abort(403, 'Unauthorized access');
        }

        return view('activity.create', compact('club'));
    }

    /**
     * Store a new club activity or announcement.
     * Only accessible by club advisors of this club.
     */
    public function store(Request $request, Club $club)
    {
        $user = Auth::user();

        if (!$user || !$user->advisedClubs()->where('clubid', $club->clubid)->exists()) {
            abort(403, 'Unauthorized access');
        }

        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'required|string',
            'isannouncement'=> 'required|boolean',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image upload
        $imagePath = $request->file('image')
            ? $request->file('image')->store('activities', 'public')
            : null;

        // Save activity using Eloquent
        $activity = $club->activities()->create([
            'activity_title' => $validated['title'],
            'activity_desc'  => $validated['description'],
            'isannouncement' => $validated['isannouncement'],
            'advisor_id'     => $user->userid, // advisor creating the activity
            'image_path'     => $imagePath,
            'activity_date'  => now(),
            'status'         => 'approved',
        ]);

        // ✅ Send notification to all approved club members
        $members = $club->memberships()->approved()->with('student')->get();
        foreach ($members as $member) {
            if ($member->student) {
                Notification::create([
                    'receiver_id' => $member->student->userid,
                    'title'       => $activity->isannouncement ? 'New Announcement' : 'New Club Activity',
                    'message'     => "A new " . ($activity->isannouncement ? "announcement" : "activity") .
                                     " has been posted in '{$club->clubname}'.",
                    'link'        => route('club.show', $club),
                    'is_read'     => false,
                ]);
            }
        }

        return redirect()->route('club.show', $club)
                         ->with('success', $validated['isannouncement']
                             ? 'Announcement posted successfully.'
                             : 'Activity created successfully.');
    }

    /**
     * Show the list of activities for managing by clubAdvisor.
     */
    public function manage(Club $club)
    {
        $user = Auth::user();

        if (!$user || !$user->advisedClubs()->where('clubid', $club->clubid)->exists()) {
            abort(403, 'Unauthorized access');
        }

        $activities = $club->activities()->latest('activity_date')->get();

        return view('activity.manage', compact('club', 'activities'));
    }

    /**
     * Show the form to edit an existing activity.
     */
    public function edit(Club $club, ClubActivity $activity)
    {
        $user = Auth::user();

        if (!$user || !$user->advisedClubs()->where('clubid', $club->clubid)->exists()) {
            abort(403, 'Unauthorized access');
        }

        return view('activity.edit', compact('club', 'activity'));
    }

    /**
     * Update an existing activity.
     */
    public function update(Request $request, Club $club, ClubActivity $activity)
    {
        $user = Auth::user();

        if (!$user || !$user->advisedClubs()->where('clubid', $club->clubid)->exists()) {
            abort(403, 'Unauthorized access');
        }

        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'required|string',
            'isannouncement'=> 'required|boolean',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle new image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($activity->image_path) {
                Storage::disk('public')->delete($activity->image_path);
            }
            $activity->image_path = $request->file('image')->store('activities', 'public');
        }

        $activity->update([
            'activity_title' => $validated['title'],
            'activity_desc'  => $validated['description'],
            'isannouncement' => $validated['isannouncement'],
        ]);

        return redirect()->route('club.activity.manage', $club)
                         ->with('success', 'Activity updated successfully.');
    }

    /**
     * Delete an activity.
     */
    public function destroy(Club $club, ClubActivity $activity)
    {
        $user = Auth::user();

        if (!$user || !$user->advisedClubs()->where('clubid', $club->clubid)->exists()) {
            abort(403, 'Unauthorized access');
        }

        if ($activity->image_path) {
            Storage::disk('public')->delete($activity->image_path);
        }

        $activity->delete();

        return back()->with('success', 'Activity deleted successfully.');
    }
}
