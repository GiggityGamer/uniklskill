<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClubProposalController extends Controller
{
    /**
     * Show the form to propose a new club
     */
    public function create()
    {
        $user = Auth::user();
        $role = $user->role ?? 'guest';

        if (!in_array($role, ['student', 'comStudent'])) {
            return redirect()->route('club.index')
                ->withErrors('Access denied. You are not authorized to propose a club.');
        }

        return view('clubs.create');
    }

    /**
     * Store a new club proposal
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // Prevent duplicate pending proposals
        $existingProposal = Club::where('proposer_id', $user->userid)
            ->where('status', 'pending')
            ->first();

        if ($existingProposal) {
            return back()->withErrors('You already have a pending club proposal. Please wait for it to be reviewed.');
        }

        // Validate input
        $request->validate([
            'clubname' => [
                'required',
                'string',
                'max:255',
                'unique:club_db,clubname',
                'regex:/^[A-Za-z\s\-]+$/'
            ],
            'clubdesc' => 'required|string|unique:club_db,clubdesc',
            'proposal' => 'required|file|mimes:pdf|max:10240',
        ], [
            'clubname.regex'   => 'Club name may only contain letters, spaces, and hyphens.',
            'clubname.unique'  => 'This club name already exists and cannot be reused.',
            'clubdesc.unique'  => 'This club description already exists and cannot be reused.',
            'proposal.required'=> 'You must upload a proposal document (PDF).',
            'proposal.mimes'   => 'Proposal must be a PDF file.',
            'proposal.max'     => 'Proposal must not exceed 10MB.',
        ]);

        // Default placeholders
        $club_banner = 'club_banners/placeholder.png';
        $club_image  = 'club_images/placeholder.jpg';

        // Store proposal PDF
        $pdf_path = $request->file('proposal')
            ? $request->file('proposal')->store('proposals', 'public')
            : null;

        // Save club proposal
        $clubProposal = Club::create([
            'clubname'    => $request->clubname,
            'clubdesc'    => $request->clubdesc,
            'club_banner' => $club_banner,
            'club_image'  => $club_image,
            'pdf_path'    => $pdf_path,
            'status'      => 'pending',
            'proposer_id' => $user->userid,
            'clubdate'    => now(),
        ]);

        // Notify admins/secretaries
        if ($clubProposal) {
            $admins = User::whereIn('role', ['admin','secretary'])
                          ->whereNotNull('userid')
                          ->get();

            foreach ($admins as $admin) {
                Notification::create([
                    'receiver_id' => $admin->userid,
                    'title'       => 'New Club Proposal Submitted',
                    'message'     => "{$user->name} has proposed a new club: '{$clubProposal->clubname}'.",
                    'link'        => route('club.proposals.manage'),
                    'is_read'     => 0,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            }

            return redirect()->route('club.proposals')
                ->with('success', 'Club proposal submitted successfully! Admins will be notified.');
        }

        return back()->withErrors('Failed to submit the club proposal.');
    }

    /**
     * Student/comStudent: view own proposals
     */
    public function index()
    {
        $user = Auth::user();
        $role = $user->role ?? 'guest';

        if (!in_array($role, ['student', 'comStudent'])) {
            return redirect()->route('club.index')->withErrors('Access denied.');
        }

        $clubProposals = Club::with('proposer')
            ->where('proposer_id', $user->userid)
            ->orderBy('clubdate', 'desc')
            ->paginate(10);

        return view('clubs.proposals', compact('clubProposals'));
    }

    /**
     * Admin/Secretary: manage all proposals with optional search
     */
    public function manage(Request $request)
    {
        $user = Auth::user();
        $role = $user->role ?? 'guest';

        if (!in_array($role, ['admin', 'secretary'])) {
            return redirect()->route('club.index')->withErrors('Access denied.');
        }

        $query = Club::with('proposer')->orderBy('clubdate', 'desc');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('clubname', 'like', "%{$search}%")
                  ->orWhereHas('proposer', function ($sub) use ($search) {
                      $sub->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $clubProposals = $query->paginate(10)->appends($request->only('search'));

        return view('clubs.manage', compact('clubProposals'));
    }

    /**
     * Approve or reject a proposal
     * Notify proposer and high committee members
     */
    public function handleAction(Request $request)
    {
        $request->validate([
            'clubid' => 'required|integer|exists:club_db,clubid',
            'action' => 'required|in:approve,reject',
        ]);

        $clubProposal = Club::findOrFail($request->clubid);
        $role = Auth::user()->role;

        if (!in_array($role, ['admin', 'secretary'])) {
            return redirect()->route('club.proposals.manage')->withErrors('Access denied.');
        }

        // Update status
        $clubProposal->status = $request->action === 'approve' ? 'approved' : 'rejected';
        $clubProposal->save();

        $statusText = ucfirst($clubProposal->status);

        // 1️⃣ Notify proposer
        $proposer = $clubProposal->proposer;
        if ($proposer && !empty($proposer->userid)) {
            Notification::create([
                'receiver_id' => $proposer->userid,
                'title'       => "Club Proposal {$statusText}",
                'message'     => "Your club proposal '{$clubProposal->clubname}' has been {$clubProposal->status} by admin.",
                'link'        => route('club.proposals'),
                'is_read'     => 0,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }

        // 2️⃣ Notify high committee (COM students) of the club if approved
        if ($clubProposal->status === 'approved') {
            $highCommittee = $clubProposal->memberships()
                ->where('is_comStudent', 1)
                ->with('student')
                ->get();

            foreach ($highCommittee as $membership) {
                $student = $membership->student;
                if ($student && !empty($student->userid)) {
                    Notification::create([
                        'receiver_id' => $student->userid,
                        'title'       => "New Club Approved",
                        'message'     => "The club '{$clubProposal->clubname}' has been approved.",
                        'link'        => route('club.show', $clubProposal->clubid),
                        'is_read'     => 0,
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', "Proposal has been {$statusText} successfully.");
    }
}
