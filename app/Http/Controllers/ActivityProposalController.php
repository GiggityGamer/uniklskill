<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\ClubProposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityProposalController extends Controller
{
    /**
     * Show the proposal form.
     */
    public function create(Club $club)
    {
        $user = Auth::user();

        // Ensure user is approved member of the club
        if (!$user->memberships()
                  ->where('clubid', $club->clubid)
                  ->where('status', 'approved')
                  ->exists()) {
            abort(403, 'You are not an approved committee member of this club.');
        }

        return view('proposals.create', compact('club'));
    }

    /**
     * Store a new proposal.
     */
    public function store(Request $request, Club $club)
    {
        $user = Auth::user();

        if (!$user->memberships()
                  ->where('clubid', $club->clubid)
                  ->where('status', 'approved')
                  ->exists()) {
            abort(403, 'Unauthorized access');
        }

        $validated = $request->validate([
            'proposal_title' => 'required|string|max:255',
            'proposal_desc'  => 'required|string',
            'proposal_date'  => 'required|date',
            'proposal_pdf'   => 'required|file|mimes:pdf|max:5120',
            'proposal_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle file uploads
        $pdfPath = $request->file('proposal_pdf')
            ? $request->file('proposal_pdf')->store('proposals/pdf', 'public')
            : null;

        $imagePath = $request->file('proposal_image')
            ? $request->file('proposal_image')->store('proposals/images', 'public')
            : null;

        ClubProposal::create([
            'clubid'         => $club->clubid,
            'proposal_title' => $validated['proposal_title'],
            'proposal_desc'  => $validated['proposal_desc'],
            'proposal_date'  => $validated['proposal_date'],
            'pdf_path'       => $pdfPath,
            'image_path'     => $imagePath,
            'status'         => 'pending',
            'is_comStudent'  => true,
            'student_id'     => $user->userid,
        ]);

        return redirect()->route('proposals.index', $club)
                         ->with('success', 'Proposal submitted successfully!');
    }

    /**
     * List proposals for a given club.
     * Advisors see all proposals, students see only their own.
     */
    public function index(Club $club)
    {
        $user = Auth::user();

        if ($user->isAdvisorOf($club)) {
            // Advisor: see all proposals
            $proposals = ClubProposal::where('clubid', $club->clubid)
                ->orderBy('proposal_date', 'desc')
                ->get();
        } else {
            // Student: see only their own proposals
            $proposals = ClubProposal::where('clubid', $club->clubid)
                ->where('student_id', $user->userid)
                ->orderBy('proposal_date', 'desc')
                ->get();
        }

        // Count pending proposals for badge
        $pendingCount = ClubProposal::where('clubid', $club->clubid)
            ->where('status', 'pending')
            ->count();

        return view('proposals.view', compact('club', 'proposals', 'pendingCount'));
    }

    /**
     * Show a single proposal detail.
     */
    public function show(Club $club, ClubProposal $proposal)
    {
        $user = Auth::user();

        // Ensure the proposal belongs to this club
        if ($proposal->clubid !== $club->clubid) {
            abort(404, 'Proposal not found in this club.');
        }

        // Advisors can view any proposal in the club
        if ($user->isAdvisorOf($club)) {
            return view('proposals.show', compact('club', 'proposal'));
        }

        // Students can only view their own proposals
        if ($proposal->student_id !== $user->userid) {
            abort(403, 'Unauthorized access to this proposal.');
        }

        return view('proposals.show', compact('club', 'proposal'));
    }

    /**
     * Approve a proposal (advisor only).
     */
    public function approve(Club $club, ClubProposal $proposal)
    {
        $user = Auth::user();

        if (!$user->isAdvisorOf($club)) {
            abort(403, 'Only club advisors can approve proposals.');
        }

        $proposal->update(['status' => 'approved']);

        return redirect()->route('proposals.index', $club)
                         ->with('success', 'Proposal approved successfully.');
    }

    /**
     * Reject a proposal (advisor only).
     */
    public function reject(Club $club, ClubProposal $proposal)
    {
        $user = Auth::user();

        if (!$user->isAdvisorOf($club)) {
            abort(403, 'Only club advisors can reject proposals.');
        }

        $proposal->update(['status' => 'rejected']);

        return redirect()->route('proposals.index', $club)
                         ->with('success', 'Proposal rejected successfully.');
    }
}
