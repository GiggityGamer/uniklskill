<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\ClubMembership;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ClubController extends Controller
{
    /**
     * Display list of clubs
     */
    public function index(Request $request)
    {
        $role = Auth::check() ? Auth::user()->role : 'guest';
        $search = $request->query('search');

        // STUDENT VIEW
        if ($role === 'student') {
            $userId = Auth::user()->userid;

            // Paginate joined clubs
            $joinedClubs = Club::whereHas('memberships', function ($q) use ($userId) {
                $q->where('student_id', $userId)
                  ->whereIn('status', ['approved', 'pending']);
            })->with(['memberships' => function ($q) use ($userId) {
                $q->where('student_id', $userId);
            }])->paginate(5);

            return view('clubs.index', [
                'role'        => $role,
                'joinedClubs' => $joinedClubs,
            ]);
        }

        // ADVISOR VIEW
        if ($role === 'clubAdvisor') {
            $clubs_to_show = Club::where('status', 'approved')
                ->where('advisor_id', Auth::user()->userid)
                ->paginate(5);

            return view('clubs.index', [
                'role'          => $role,
                'clubs_to_show' => $clubs_to_show,
            ]);
        }

        // ADMIN / SECRETARY / GUEST VIEW
        $query = Club::where('status', 'approved');

        // Apply search filter for admin, secretary, and guest
        if (in_array($role, ['admin', 'secretary', 'guest']) && $search) {
            $query->where('clubname', 'like', "%{$search}%");
        }

        $clubs_to_show = $query->paginate(5);

        return view('clubs.index', [
            'role'          => $role,
            'clubs_to_show' => $clubs_to_show,
            'search'        => $search,
        ]);
    }

    /**
     * Show club details with paginated activities for carousel view
     */
    public function show($clubid)
    {
        $club = Club::with(['advisor', 'approvedMembers.student'])
            ->where('status', 'approved')
            ->findOrFail($clubid);

        // Paginate activities 1 per page for carousel
        $activities = $club->activities()
            ->orderBy('activity_date', 'desc')
            ->paginate(1);

        return view('clubs.show', compact('club', 'activities'));
    }

    /**
     * Allow Admin, Club Advisor, High Committee to edit a club
     */
    public function edit($clubid)
    {
        $club = Club::findOrFail($clubid);
        $user = Auth::user();
        $role = strtolower($user->role);

        // 1. ADMIN — can edit any club
        if ($role === 'admin') {
            return view('clubs.edit', compact('club'));
        }

        // 2. CLUB ADVISOR — can edit only their own club
        if ($role === 'clubadvisor' && $club->advisor_id == $user->userid) {
            return view('clubs.edit', compact('club'));
        }

        // 3. HIGH COMMITTEE — membership logic
        $isHighCom = ClubMembership::where('clubid', $clubid)
            ->where('student_id', $user->userid)
            ->where('is_comStudent', true)
            ->exists();

        if ($isHighCom) {
            return view('clubs.edit', compact('club'));
        }

        // 4. NO PERMISSION
        abort(403, 'Unauthorized');
    }

    /**
     * Allow Admin, Club Advisor, High Committee to update a club
     */
    public function update(Request $request, Club $club)
    {
        $user = Auth::user();
        $role = strtolower($user->role);

        // 1. ADMIN — can update any club
        if ($role === 'admin') {
            return $this->performUpdate($request, $club);
        }

        // 2. CLUB ADVISOR — only their club
        if ($role === 'clubadvisor' && $club->advisor_id == $user->userid) {
            return $this->performUpdate($request, $club);
        }

        // 3. HIGH COMMITTEE — membership logic
        $isHighCom = $club->memberships()
            ->where('student_id', $user->userid)
            ->where('is_comStudent', true)
            ->exists();

        if ($isHighCom) {
            return $this->performUpdate($request, $club);
        }

        // 4. NO PERMISSION
        abort(403, 'Unauthorized');
    }

    /**
     * Shared update logic for admin, advisor, and high committee
     */
    private function performUpdate(Request $request, Club $club)
    {
        $request->validate([
            'clubname'    => 'required|string|max:255',
            'clubdesc'    => 'required|string',
            'club_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'club_image'  => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $club->clubname = $request->clubname;
        $club->clubdesc = $request->clubdesc;

        // Handle club banner upload
        if ($request->hasFile('club_banner')) {
            // Delete old banner if exists
            if ($club->club_banner && Storage::disk('public')->exists($club->club_banner)) {
                Storage::disk('public')->delete($club->club_banner);
            }
            $club->club_banner = $request->file('club_banner')->store('clubs/banners', 'public');
        }

        // Handle club profile image upload
        if ($request->hasFile('club_image')) {
            // Delete old image if exists
            if ($club->club_image && Storage::disk('public')->exists($club->club_image)) {
                Storage::disk('public')->delete($club->club_image);
            }
            $club->club_image = $request->file('club_image')->store('clubs/images', 'public');
        }

        $club->save();

        return redirect()->route('club.show', $club)
                         ->with('alert', 'Club updated successfully.');
    }

    /**
     * Allow student to join a club or resubmit if previously rejected
     */
    public function joinClub(Request $request)
    {
        $request->validate([
            'clubid' => 'required|exists:club_db,clubid',
        ]);

        $userId = Auth::user()->userid;

        $membership = ClubMembership::where('clubid', $request->clubid)
            ->where('student_id', $userId)
            ->first();

        if ($membership) {
            // Resubmit rejected request
            if ($membership->status === 'rejected') {
                $membership->status = 'pending';
                $membership->save();

                $club = $membership->club;
                if ($club && $club->advisor) {
                    Notification::create([
                        'receiver_id' => $club->advisor->userid,
                        'title'       => 'Resubmitted Club Join Request',
                        'message'     => Auth::user()->name . " has resubmitted a join request for your club '{$club->clubname}'.",
                        'link'        => route('membership.manage', $club->clubid),
                    ]);
                }

                return back()->with('alert', 'Your join request has been resubmitted and is now pending.');
            }

            return back()->with('alert', 'You already have a join request or membership.');
        }

        // New join request
        $membership = ClubMembership::create([
            'clubid'     => $request->clubid,
            'student_id' => $userId,
            'status'     => 'pending',
        ]);

        $club = $membership->club;
        if ($club && $club->advisor) {
            Notification::create([
                'receiver_id' => $club->advisor->userid,
                'title'       => 'New Club Join Request',
                'message'     => Auth::user()->name . " has requested to join your club '{$club->clubname}'.",
                'link'        => route('membership.manage', $club->clubid),
            ]);
        }

        return back()->with('alert', 'Join request submitted!');
    }

    /**
     * Show clubs not joined by student with search
     */
    public function other(Request $request)
    {
        $user = Auth::user();
        $search = $request->query('search');

        $joinedClubIds = $user->memberships()->pluck('clubid')->toArray();

        $query = Club::whereNotIn('clubid', $joinedClubIds)
            ->where('status', 'approved');

        if ($search) {
            $query->where('clubname', 'like', "%{$search}%");
        }

        $notJoinedClubs = $query->paginate(10)->appends(['search' => $search]);

        return view('clubs.other', compact('notJoinedClubs', 'search'));
    }

    /**
     * Delete a club (admin only)
     */
    public function destroy($clubid)
    {
        $club = Club::findOrFail($clubid);

        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $club->delete();

        return redirect()->route('club.index')
            ->with('alert', 'Club deleted successfully.');
    }
}
