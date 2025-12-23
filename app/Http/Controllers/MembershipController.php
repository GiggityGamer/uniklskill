<?php

namespace App\Http\Controllers;

use App\Models\ClubMembership;
use App\Models\Club;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MembershipController extends Controller
{
    /**
     * Display Pending Requests and Approved Members for a club
     */
    public function manage(Club $club, Request $request)
    {
        $filter = $request->query('filter');

        // Eager load relationships
        $club->load(['memberships.student', 'memberships.approvedByUser']);

        $pendingRequests = $club->memberships()->pending()
            ->with('student')
            ->orderByDesc('request_date')
            ->get();

        $approvedQuery = $club->memberships()->approved()
            ->with(['student', 'approvedByUser'])
            ->orderByDesc('approved_at');

        // Apply filter by year or month
        if ($filter) {
            $approvedQuery->where(function($q) use ($filter) {
                if (preg_match('/^\d{4}$/', $filter)) {
                    $q->whereYear('approved_at', $filter);
                } elseif (preg_match('/^\d{4}-\d{2}$/', $filter)) {
                    [$year, $month] = explode('-', $filter);
                    $q->whereYear('approved_at', $year)
                      ->whereMonth('approved_at', $month);
                }
            });
        }

        $approvedMembers = $approvedQuery->get();

        return view('membership.manage', [
            'club'     => $club,
            'requests' => $pendingRequests,
            'members'  => $approvedMembers,
        ]);
    }

    /**
     * Handle Approve / Reject / Promote / Demote / Remove actions
     */
    public function handleAction(Request $request)
    {
        $validated = $request->validate([
            'membership_id' => 'required|exists:club_membership_db,membership_id',
            'action'        => 'required|string',
        ]);

        $membership = ClubMembership::findOrFail($validated['membership_id']);
        $user = Auth::user();
        $student = $membership->student;
        $clubName = $membership->club->clubname;

        switch ($validated['action']) {
            case 'approve':
                $membership->status      = 'approved';
                $membership->approved_at = now();
                $membership->approved_by = $user->userid;
                $membership->save();

                $this->sendNotification($student, 'Membership Approved', "Your membership in '{$clubName}' has been approved by {$user->name}.");
                $alert = "Request approved!";
                break;

            case 'reject':
                $membership->status = 'rejected';
                $membership->save();

                $this->sendNotification($student, 'Membership Rejected', "Your membership in '{$clubName}' has been rejected by {$user->name}.");
                $alert = "Request rejected!";
                break;

            case 'promote_comStudent':
                $membership->is_comStudent = true;
                $membership->save();

                $this->sendNotification($student, 'Promoted to Committee', "You have been promoted to committee member in '{$clubName}' by {$user->name}.");
                $alert = "Member promoted to committee!";
                break;

            case 'demote_comStudent':
                $membership->is_comStudent = false;
                $membership->save();

                $this->sendNotification($student, 'Demoted from Committee', "You have been demoted from committee member in '{$clubName}' by {$user->name}.");
                $alert = "Member demoted to student!";
                break;

            case 'remove':
                $membership->delete();

                $this->sendNotification($student, 'Membership Removed', "Your membership in '{$clubName}' has been removed by {$user->name}.");
                $alert = "Member removed!";
                break;

            default:
                return back()->with('alert', 'Invalid action.');
        }

        return redirect()
            ->route('membership.manage', $membership->clubid)
            ->with('alert', $alert);
    }

    /**
     * Approve all pending requests for a club
     */
    public function approveAll(Club $club)
    {
        $user = Auth::user();
        $pending = $club->memberships()->pending()->get();

        foreach ($pending as $membership) {
            $membership->status      = 'approved';
            $membership->approved_at = now();
            $membership->approved_by = $user->userid;
            $membership->save();

            $this->sendNotification(
                $membership->student,
                'Membership Approved',
                "Your membership in '{$club->clubname}' has been approved by {$user->name}."
            );
        }

        return redirect()
            ->route('membership.manage', $club->clubid)
            ->with('alert', 'All pending requests approved!');
    }

    /**
     * Delete all approved members based on filter (year/month)
     */
    public function deleteAll(Request $request, Club $club)
    {
        $filter = $request->input('filter');

        $query = $club->memberships()->approved();

        if ($filter) {
            $query->where(function($q) use ($filter) {
                if (preg_match('/^\d{4}$/', $filter)) {
                    $q->whereYear('approved_at', $filter);
                } elseif (preg_match('/^\d{4}-\d{2}$/', $filter)) {
                    [$year, $month] = explode('-', $filter);
                    $q->whereYear('approved_at', $year)
                      ->whereMonth('approved_at', $month);
                }
            });
        }

        $members = $query->get();

        foreach ($members as $membership) {
            $this->sendNotification(
                $membership->student,
                'Membership Removed',
                "Your membership in '{$club->clubname}' has been removed for re-registration."
            );
            $membership->delete();
        }

        return redirect()
            ->route('membership.manage', $club->clubid)
            ->with('alert', 'Filtered members have been removed.');
    }

    /**
     * SET HIGH COMMITTEE ROLE (Advisor only)
     */
    public function setRole(Request $request)
    {
        $validated = $request->validate([
            'membership_id'  => 'required|exists:club_membership_db,membership_id',
            'committee_role' => 'nullable|string|max:50',
        ]);

        $user = Auth::user();

        $membership = ClubMembership::with('club')->findOrFail($validated['membership_id']);

        // Only club advisor can set role
        $isAdvisor = $user->advisedClubs()
            ->where('clubid', $membership->clubid)
            ->exists();

        if (!$isAdvisor) {
            abort(403, 'Unauthorized');
        }

        $membership->committee_role = $validated['committee_role'];
        $membership->save();

        return back()->with('alert', 'High committee role updated successfully.');
    }

    /**
     * Helper method to send notifications safely
     */
    protected function sendNotification($student, $title, $message)
    {
        if ($student) {
            Notification::create([
                'receiver_id' => $student->userid,
                'title'       => $title,
                'message'     => $message,
                'link'        => null,
                'is_read'     => false,
            ]);
        }
    }
}
