@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Club Proposals</h2>
        <a href="{{ route('club.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left-circle"></i> Back to Clubs
        </a>
    </div>

    <!-- Action Buttons -->
    @auth
        @if(in_array(Auth::user()->role, ['student', 'comStudent']))
            <a href="{{ route('club.create') }}" class="btn btn-primary mb-3">
                <i class="bi bi-plus-circle"></i> Propose New Club
            </a>
        @endif
    @endauth

    <!-- Success Message -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Proposals Table -->
    @if($clubProposals->isNotEmpty())
        <div class="table-responsive shadow-sm rounded">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">Club Name</th>
                        <th scope="col">Proposer</th>
                        <th scope="col">Date Proposed</th>
                        <th scope="col">Proposal File</th>
                        <th scope="col" class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($clubProposals as $index => $proposal)
                        <tr>
                            <td class="fw-semibold">{{ $proposal->clubname }}</td>
                            <td>{{ $proposal->proposer->name ?? 'Unknown' }}</td>
                            <td>
                                {{ $proposal->clubdate instanceof \Carbon\Carbon
                                    ? $proposal->clubdate->format('Y-m-d')
                                    : \Carbon\Carbon::parse($proposal->clubdate)->format('Y-m-d') }}
                            </td>
                            <td>
                                @if ($proposal->pdf_path)
                                    <a href="{{ asset('storage/' . $proposal->pdf_path) }}"
                                       class="btn btn-sm btn-outline-primary" target="_blank">
                                        <i class="bi bi-file-earmark-pdf"></i> Download PDF
                                    </a>
                                @else
                                    <span class="text-muted fst-italic">No proposal file</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($proposal->status === 'pending')
                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-hourglass-split"></i> Pending
                                    </span>
                                @elseif ($proposal->status === 'approved')
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle"></i> Approved
                                    </span>
                                @elseif ($proposal->status === 'rejected')
                                    <span class="badge bg-danger">
                                        <i class="bi bi-x-circle"></i> Rejected
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ ucfirst($proposal->status) }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-3">
            {{ $clubProposals->links() }}
        </div>
    @else
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> No club proposals found.
        </div>
    @endif
</div>
@endsection
