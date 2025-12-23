<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;

class AdvisorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');

        // Restrict access to admins only
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->isAdmin()) {
                abort(403, 'Access denied.');
            }
            return $next($request);
        });
    }

    /**
     * Display advisor management page
     */
    public function index(Request $request)
    {
        $clubs = Club::with('advisor')->get();

        // Advisors that are available (role = clubAdvisor)
        $availableAdvisors = User::where('role', 'clubAdvisor')
            ->whereDoesntHave('advisedClubs')
            ->get();

        // Optional back-to-club view
        $backClub = $request->query('club_id')
            ? Club::find($request->query('club_id'))
            : null;

        return view('advisor.manage', compact('clubs', 'availableAdvisors', 'backClub'));
    }

    /**
     * Assign advisor to a club
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'assign_club_id' => 'required|exists:club_db,clubid',
            'advisor_id'     => 'required|exists:users_db,userid',
        ]);

        $club = Club::findOrFail($validated['assign_club_id']);
        $advisor = User::where('userid', $validated['advisor_id'])->firstOrFail();

        $club->advisor_id = $advisor->userid;
        $club->save();

        // Send notification to advisor about assignment
        Notification::create([
            'receiver_id' => $advisor->userid,
            'title'       => 'Assigned as Club Advisor',
            'message'     => "You have been assigned as advisor for '{$club->clubname}' by the admin.",
            'link'        => route('club.show', $club->clubid),
            'is_read'     => false,
        ]);

        return redirect()->route('advisors.index')
            ->with('success', 'Advisor assigned successfully.');
    }

    /**
     * Unassign advisor from a club
     */
    public function destroy($clubId)
    {
        $club = Club::findOrFail($clubId);
        $advisor = $club->advisor; // previous advisor

        $club->advisor_id = null;
        $club->save();

        // Send notification to advisor about unassignment
        if ($advisor) {
            Notification::create([
                'receiver_id' => $advisor->userid,
                'title'       => 'Unassigned from Club',
                'message'     => "You have been unassigned as advisor for '{$club->clubname}' by the admin.",
                'link'        => null,
                'is_read'     => false,
            ]);
        }

        return redirect()->route('advisors.index')
            ->with('success', 'Advisor unassigned successfully.');
    }
}
