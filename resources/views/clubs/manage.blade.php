@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Proposal Management</h2>

    <!-- Button to view all clubs -->
    <a href="{{ route('club.index') }}" class="btn btn-primary mb-3">View All Clubs</a>

    <!-- Search form -->
    <form method="GET" action="{{ route('club.proposals.manage') }}" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control"
                   placeholder="Search by club name or proposer..."
                   value="{{ request('search') }}">
            <button class="btn btn-outline-secondary" type="submit">Search</button>
        </div>
    </form>

    @forelse ($clubProposals as $index => $club)
        @if ($loop->first)
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Club Name</th>
                        <th>Proposer</th>
                        <th>Date Proposed</th>
                        <th>Status</th>
                        <th>Proposal File</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
        @endif

        <tr>
            <td>{{ $clubProposals->firstItem() + $index }}</td>
            <td>{{ $club->clubname }}</td>
            <td>{{ $club->proposer->name ?? 'Unknown' }}</td>
            <td>{{ $club->clubdate?->format('Y-m-d') }}</td>

            <!-- Status column -->
            <td class="text-center">
                @if($club->status === 'approved')
                    <span class="badge bg-success">Approved</span>
                @elseif($club->status === 'rejected')
                    <span class="badge bg-danger">Rejected</span>
                @else
                    <span class="badge bg-warning text-dark">Pending</span>
                @endif
            </td>

            <!-- Proposal file -->
            <td>
                @if ($club->pdf_path)
                    <a href="{{ asset('storage/' . $club->pdf_path) }}"
                       class="btn btn-sm btn-outline-primary" target="_blank">
                       Download PDF
                    </a>
                @else
                    <span class="text-muted">No file</span>
                @endif
            </td>

            <!-- Action column -->
            <td class="text-center">
                @auth
                    @if(in_array(auth()->user()->role, ['admin','secretary']) && $club->status === 'pending')
                        <form action="{{ route('club.proposals.action') }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="clubid" value="{{ $club->clubid }}">
                            <button type="submit" name="action" value="approve"
                                    class="btn btn-sm btn-outline-success">Approve</button>
                            <button type="submit" name="action" value="reject"
                                    class="btn btn-sm btn-outline-danger">Reject</button>
                        </form>
                    @else
                        <a href="{{ route('club.show', $club->clubid) }}"
                           class="btn btn-sm btn-outline-info">View Club</a>
                    @endif
                @endauth
            </td>
        </tr>

        @if ($loop->last)
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $clubProposals->links() }}
            </div>
        @endif
    @empty
        <p class="text-muted">No proposals found.</p>
    @endforelse
</div>
@endsection
