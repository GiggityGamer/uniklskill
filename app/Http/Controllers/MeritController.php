<?php

namespace App\Http\Controllers;

use App\Models\ClubMembership;
use App\Models\ClubProposal;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MeritController extends Controller
{
    public function index(Request $request)
    {
        $user   = Auth::user();
        $role   = $user->role;
        $userid = $user->userid;
        $search = $request->input('search', '');

        // ----------------------------
        // Club Memberships
        // ----------------------------
        $memberships = ClubMembership::with(['club', 'student'])
            ->when(in_array($role, ['student','comStudent']), fn($q) => $q->where('student_id', $userid))
            ->when($search, function ($q) use ($search) {
                $q->whereHas('club', fn($c) => $c->where('clubname', 'LIKE', "%{$search}%"))
                  ->orWhereHas('student', fn($s) => $s->where('name', 'LIKE', "%{$search}%"));
            })
            ->get();

        // ----------------------------
        // Simple GHOCS-style merit calculation for memberships
        // ----------------------------
        foreach ($memberships as $m) {
            $baseMark = $m->mark ?? 0;

            // Role multiplier: member = 1, committee/exco = 1.5
            $roleMultiplier = $m->is_comStudent ? 1.5 : 1;

            // Total merit = mark * multiplier
            $m->total_merit = round($baseMark * $roleMultiplier, 2);
        }

        // ----------------------------
        // Club Activity Proposals
        // ----------------------------
        $activities = ClubProposal::with(['club','student'])
            ->where('status', 'approved')
            ->when(in_array($role, ['student','comStudent']), fn($q) => $q->where('student_id', $userid))
            ->when(in_array($role, ['admin','secretary']), fn($q) => $q->where(function($sub){
                $sub->whereNull('mark')->orWhere('mark', 0);
            }))
            ->when($search, function ($q) use ($search) {
                $q->whereHas('club', fn($c) => $c->where('clubname', 'LIKE', "%{$search}%"))
                  ->orWhereHas('student', fn($s) => $s->where('name', 'LIKE', "%{$search}%"))
                  ->orWhere('proposal_title', 'LIKE', "%{$search}%");
            })
            ->get();

        // ----------------------------
        // Simple GHOCS-style merit calculation for activities
        // ----------------------------
        foreach ($activities as $a) {
            $baseMark = $a->mark ?? 0;

            // Role multiplier: student = 1, comStudent = 1.5, sdcl/admin = 2
            if(in_array($role, ['sdcl', 'admin'])) {
                $roleMultiplier = 2;
            } elseif($role === 'comStudent') {
                $roleMultiplier = 1.5;
            } else {
                $roleMultiplier = 1;
            }

            $a->total_merit = round($baseMark * $roleMultiplier, 2);
        }

        return view('merits.index', compact('memberships', 'activities', 'role', 'search'));
    }

    public function edit($type, $id)
    {
        $user = Auth::user();

        if ($type === 'membership') {
            $membership = ClubMembership::with(['club','student'])->findOrFail($id);
            if (!in_array($user->role, ['admin','secretary'])) abort(403);
            return view('merits.edit', ['type' => $type, 'record' => $membership]);
        }

        if ($type === 'proposal') {
            $proposal = ClubProposal::with(['club','student'])->findOrFail($id);
            if (!in_array($user->role, ['admin','secretary','sdcl'])) abort(403);
            return view('merits.edit', ['type' => $type, 'record' => $proposal]);
        }

        abort(404);
    }

    public function updateMark(Request $request)
    {
        $validated = $request->validate([
            'mark'          => ['required', 'integer', 'min:0'],
            'membership_id' => ['nullable', 'integer', 'exists:club_membership_db,membership_id'],
            'proposal_id'   => ['nullable', 'integer', 'exists:club_activity_proposal_db,proposalid'],
        ]);

        $user = Auth::user();

        // ------------------------
        // Membership mark
        // ------------------------
        if (!empty($validated['membership_id'])) {
            $membership = ClubMembership::with('student')->findOrFail($validated['membership_id']);

            if (!in_array($user->role, ['admin', 'secretary'])) {
                abort(403, 'Unauthorized');
            }

            $membership->mark = $validated['mark'];
            $membership->save();

            // Notify student
            if ($membership->student) {
                Notification::create([
                    'receiver_id' => $membership->student->userid,
                    'title'       => 'Membership Mark Updated',
                    'message'     => "Your mark for '{$membership->club->clubname}' membership has been updated to {$membership->mark} by {$user->name}.",
                    'link'        => route('merits.index'),
                ]);
            }

            return redirect()->route('merits.index')->with('success', 'Membership mark updated successfully.');
        }

        // ------------------------
        // Proposal mark
        // ------------------------
        if (!empty($validated['proposal_id'])) {
            $proposal = ClubProposal::with('student')->findOrFail($validated['proposal_id']);

            if (!in_array($user->role, ['admin', 'secretary', 'sdcl'])) {
                abort(403, 'Unauthorized');
            }

            $proposal->mark = $validated['mark'];
            $proposal->save();

            // Notify student
            if ($proposal->student) {
                Notification::create([
                    'receiver_id' => $proposal->student->userid,
                    'title'       => 'Proposal Mark Updated',
                    'message'     => "Your mark for proposal '{$proposal->proposal_title}' in '{$proposal->club->clubname}' has been updated to {$proposal->mark} by {$user->name}.",
                    'link'        => route('merits.index'),
                ]);
            }

            return redirect()->route('merits.index')->with('success', 'Proposal mark updated successfully.');
        }

        abort(422, 'No valid target provided.');
    }
}
