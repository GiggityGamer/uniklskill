@extends('layouts.app')

@section('content')
<div class="container my-5">

    @if(session('alert'))
        <div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert">
            {{ session('alert') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Header and Back Button -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Manage Members - <span class="text-primary">{{ $club->clubname }}</span></h2>
        <a href="{{ route('club.show', $club->clubid) }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left-circle"></i> Back to Club
        </a>
    </div>

    @php
        $user = auth()->user();
        $membership = $club->memberships->firstWhere('student_id', $user->userid);
        $isAdvisor = $user->advisedClubs()->where('clubid', $club->clubid)->exists();
        $isHighCommittee = $membership && $membership->status === 'approved' && $membership->is_comStudent;
        $activeTab = request('tab', ($isAdvisor || $isHighCommittee) ? 'pending' : 'approved');

        $committeeRoles = [
            'President',
            'Vice President',
            'Secretary',
            'Vice Secretary',
            'Treasurer',
            'Vice Treasurer',
            'EXCO Multimedia'
        ];
    @endphp

    <!-- Tabs -->
    <ul class="nav nav-tabs mb-3" id="clubTab" role="tablist">
        @if($isAdvisor || $isHighCommittee)
        <li class="nav-item">
            <button class="nav-link {{ $activeTab == 'pending' ? 'active' : '' }}"
                    data-bs-toggle="tab" data-bs-target="#pending" type="button">
                Pending Requests
            </button>
        </li>
        @endif

        @if($isAdvisor)
        <li class="nav-item">
            <button class="nav-link {{ $activeTab == 'approved' ? 'active' : '' }}"
                    data-bs-toggle="tab" data-bs-target="#approved" type="button">
                Approved Members
            </button>
        </li>
        @endif
    </ul>

    <div class="tab-content">

        {{-- ===================== PENDING TAB ===================== --}}
        @if($isAdvisor || $isHighCommittee)
        <div class="tab-pane fade {{ $activeTab == 'pending' ? 'show active' : '' }}" id="pending">
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-white fw-bold">
                    <i class="bi bi-clock-history me-2"></i>Pending Membership Requests
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0 align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Requested At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($requests as $member)
                                <tr>
                                    <td>{{ $member->student?->name ?? 'N/A' }}</td>
                                    <td>{{ $member->student?->email ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($member->request_date)->format('Y-m-d') }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('membership.handleAction') }}" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="membership_id" value="{{ $member->membership_id }}">
                                            <input type="hidden" name="tab" value="pending">

                                            <button name="action" value="approve" class="btn btn-success btn-sm">Approve</button>
                                            <button name="action" value="reject" class="btn btn-danger btn-sm">Reject</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-muted py-3">No pending requests.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        {{-- ===================== APPROVED MEMBERS ===================== --}}
        @if($isAdvisor)
        <div class="tab-pane fade {{ $activeTab == 'approved' ? 'show active' : '' }}" id="approved">

            <div class="card shadow-sm mb-3">
                <div class="card-header bg-white fw-bold">
                    <i class="bi bi-people-fill me-2"></i>Approved Members
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0 align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Approved By</th>
                                <th>Committee</th>
                                <th>High Committee Role</th>
                                <th>Approved At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($members as $member)
                                <tr>
                                    <td>{{ $member->student?->name ?? 'N/A' }}</td>
                                    <td>{{ $member->student?->email ?? '-' }}</td>
                                    <td>{{ $member->approvedByUser?->name ?? 'N/A' }}</td>

                                    <td>
                                        @if($member->is_comStudent)
                                            <span class="badge bg-info text-dark">Yes</span>
                                        @else
                                            <span class="badge bg-secondary">No</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($member->is_comStudent)
                                            <form method="POST" action="{{ route('membership.setRole') }}">
                                                @csrf
                                                <input type="hidden" name="membership_id" value="{{ $member->membership_id }}">
                                                <select name="committee_role"
                                                        class="form-select form-select-sm"
                                                        onchange="this.form.submit()">
                                                    <option value="">-- Select Role --</option>
                                                    @foreach($committeeRoles as $role)
                                                        <option value="{{ $role }}"
                                                            {{ $member->committee_role === $role ? 'selected' : '' }}>
                                                            {{ $role }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </form>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>

                                    <td>{{ \Carbon\Carbon::parse($member->approved_at)->format('Y-m-d') }}</td>

                                    <td>
                                        <form method="POST" action="{{ route('membership.handleAction') }}" class="d-inline"
                                              onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            <input type="hidden" name="membership_id" value="{{ $member->membership_id }}">
                                            <input type="hidden" name="tab" value="approved">

                                            @if(!$member->is_comStudent)
                                                <button name="action" value="promote_comStudent"
                                                        class="btn btn-info btn-sm">
                                                    Promote
                                                </button>
                                            @else
                                                <button name="action" value="demote_comStudent"
                                                        class="btn btn-secondary btn-sm">
                                                    Demote
                                                </button>
                                            @endif

                                            <button name="action" value="remove"
                                                    class="btn btn-danger btn-sm">
                                                Remove
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-muted py-3">No approved members found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
