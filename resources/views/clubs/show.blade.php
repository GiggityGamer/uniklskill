@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    {{-- Club Banner --}}
    @if($club->club_banner)
        <img src="{{ asset('storage/' . $club->club_banner) }}" alt="Club Banner"
             class="img-fluid club-banner" style="width:100%; height:300px; object-fit:cover;">
    @else
        <div class="bg-secondary text-white text-center py-5 club-banner">
            <h2>No Club Banner Uploaded</h2>
        </div>
    @endif
</div>

{{-- Back to Clubs & Member Count --}}
<div class="container mt-4 d-flex justify-content-between align-items-center">
    <a href="{{ route('club.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left-circle"></i> Back to Clubs
    </a>
    <span class="fw-bold">Members: {{ $club->approvedMembers()->count() }}</span>
</div>

{{-- Initialize Membership for current student --}}
@php
    $membership = null;
    if(auth()->check() && auth()->user()->role === 'student') {
        $membership = $club->memberships->firstWhere('student_id', auth()->user()->userid);
    }
@endphp

{{-- Join / Request Section --}}
@auth
@if(auth()->user()->role === 'student')
<div class="container my-4">
    @if($membership)
        @if($membership->status === 'pending')
            <div class="alert alert-warning text-center">
                <i class="bi bi-clock-history"></i> Your join request is <strong>Pending Approval</strong>.
            </div>
        @elseif($membership->status === 'approved')
            <div class="alert alert-success text-center">
                <i class="bi bi-check-circle"></i> You are a <strong>
                    @if($membership->is_comStudent)
                        High Committee
                        @if(!empty($membership->committee_role))
                            ({{ $membership->committee_role }})
                        @endif
                    @else
                        Member
                    @endif
                </strong>.
            </div>
            <div class="text-center mt-3 d-flex gap-2 flex-wrap justify-content-center">
                <a href="{{ route('proposals.create', $club) }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Propose Activity
                </a>
                <a href="{{ route('proposals.index', $club) }}" class="btn btn-outline-secondary">
                    <i class="bi bi-eye"></i> View Proposals
                </a>
            </div>
        @elseif($membership->status === 'rejected')
            <div class="alert alert-danger text-center">
                <i class="bi bi-x-circle"></i> Your join request was <strong>Rejected</strong>.
            </div>
            <form method="POST" action="{{ route('club.join') }}" class="mt-2 text-center">
                @csrf
                <input type="hidden" name="clubid" value="{{ $club->clubid }}">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-arrow-clockwise"></i> Resubmit Join Request
                </button>
            </form>
        @endif
    @else
        <div class="card border-success shadow-sm text-center p-4">
            <h4>Interested in joining {{ $club->clubname }}?</h4>
            <form method="POST" action="{{ route('club.join') }}">
                @csrf
                <input type="hidden" name="clubid" value="{{ $club->clubid }}">
                <button type="submit" class="btn btn-success mt-3">
                    <i class="bi bi-person-plus-fill"></i> Request To Join
                </button>
            </form>
        </div>
    @endif
</div>
@endif
@endauth

{{-- Guest or Secretary Info --}}
@guest
<div class="container my-4">
    <div class="alert alert-success text-center fs-5">
        <i class="bi bi-info-circle"></i> Interested in joining <strong>{{ $club->clubname }}</strong>?
        <a href="{{ route('auth.register') }}" class="text-primary"><i class="bi bi-person-plus"></i> Register Now</a> and become a member!
    </div>
</div>
@endguest

@auth
@if(auth()->user()->role === 'secretary')
<div class="container my-4">
    <div class="alert alert-success text-center fs-5">
        <i class="bi bi-info-circle"></i> Interested in joining <strong>{{ $club->clubname }}</strong>?
        <a href="{{ route('auth.register') }}" class="text-primary"><i class="bi bi-person-plus"></i> Register Now</a> and become a member!
    </div>
</div>
@endif
@endauth

{{-- Club Info & Tabs --}}
<div class="container my-5">
    <div class="row">
        {{-- Left Column --}}
        <div class="col-md-4">
            {{-- Club Card --}}
            <div class="card mb-3 shadow-sm">
                <img src="{{ $club->club_image ? asset('storage/' . $club->club_image) : asset('images/placeholder.jpg') }}"
                     class="card-img-top" alt="Club Image">
                <div class="card-body">
                    <h5 class="card-title text-center">{{ $club->clubname }}</h5>
                    <p class="card-text">{!! nl2br(e($club->clubdesc)) !!}</p>

                    {{-- Edit Club Info --}}
                    @auth
                        @php
                            $user = auth()->user();
                            $canEdit = $user->role === 'admin' ||
                                       ($membership && $membership->status === 'approved' && $membership->is_comStudent) ||
                                       $user->advisedClubs()->where('clubid', $club->clubid)->exists();
                        @endphp
                        @if($canEdit)
                            <a href="{{ route('club.edit', $club) }}" class="btn btn-success w-100">
                                <i class="bi bi-pencil-square"></i> Edit Club Info
                            </a>
                        @endif
                    @endauth
                </div>
                <div class="card-footer text-muted text-center">
                    Established: {{ $club->clubdate->format('Y-m-d') }}
                </div>
            </div>

            {{-- Advisor, High Committee & Members Tabs --}}
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Advisor & Members</h5>
                    <ul class="nav nav-tabs">
                        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#advisor">Advisor</button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#highcom">High Committee</button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#membersTab">Members</button></li>
                    </ul>

                    <div class="tab-content mt-3">
                        {{-- Advisor Tab --}}
                        <div class="tab-pane fade show active" id="advisor">
                            @if($club->advisor)
                                <p>
                                    <strong>Name:</strong> {{ $club->advisor->name ?? 'N/A' }}
                                    <span class="badge bg-primary">{{ $club->advisor->title ?? 'Club Advisor' }}</span>
                                </p>
                                <p><strong>Email:</strong> {{ $club->advisor->email ?? 'N/A' }}</p>
                                <p><strong>Phone:</strong> {{ $club->advisor->phone ?? 'N/A' }}</p>
                            @else
                                <p class="text-muted">No Advisor Assigned</p>
                            @endif

                            {{-- Manage Advisor Button (SDCL or Admin Only) --}}
                            @auth
                                @php
                                    $user = auth()->user();
                                    $canManageAdvisor = in_array($user->role, ['sdcl', 'admin']);
                                @endphp

                                @if($canManageAdvisor)
                                    <a href="{{ route('advisors.index', $club) }}" class="btn btn-warning w-100 mt-2">
                                        <i class="bi bi-person-badge"></i> Manage Advisor
                                    </a>
                                @endif
                            @endauth
                        </div>

                        {{-- High Committee Tab --}}
                        <div class="tab-pane fade" id="highcom">
                            @if($club->highComMembers()->exists())
                                <ul class="list-group list-group-flush">
                                    @foreach($club->highComMembers as $member)
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                {{ $member->student->name ?? 'Unknown Student' }}
                                                <br>
                                                <small class="text-muted">{{ $member->student->phone ?? 'N/A' }}</small>
                                            </div>

                                            {{-- Committee Role Badge --}}
                                            @if(!empty($member->committee_role))
                                                <span class="badge bg-primary">{{ $member->committee_role }}</span>
                                            @else
                                                <span class="badge bg-secondary">Committee</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-muted">No High-Committee Members yet.</p>
                            @endif
                        </div>

                        {{-- Members Tab --}}
                        <div class="tab-pane fade" id="membersTab">
                            <p class="text-center fs-5 mb-2">
                                Total Members: <strong>{{ $club->approvedMembers()->count() }}</strong>
                            </p>

                            @if($club->approvedMembers()->where('is_comStudent', false)->exists())
                                <ul class="list-group list-group-flush">
                                    @foreach($club->approvedMembers()->where('is_comStudent', false)->get() as $member)
                                        <li class="list-group-item">{{ $member->student->name ?? 'Unknown' }}</li>
                                    @endforeach
                                </ul>
                            @endif

                            {{-- Manage Members Button for High Committee and Advisor Only --}}
                            @auth
                                @php
                                    $user = auth()->user();
                                    $membership = $club->memberships->firstWhere('student_id', $user->userid);
                                    $canManageMembers = ($membership && $membership->status === 'approved' && $membership->is_comStudent) ||
                                                        $user->advisedClubs()->where('clubid', $club->clubid)->exists();
                                @endphp

                                @if($canManageMembers)
                                    <div class="d-flex justify-content-center mt-3">
                                        <a href="{{ route('membership.manage', $club) }}" class="btn btn-primary w-100 mt-2">
                                            <i class="bi bi-people"></i> Manage Members
                                        </a>
                                    </div>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </div>

            {{-- Advisor Manage Card --}}
            @auth
            @if(auth()->user()->advisedClubs()->where('clubid', $club->clubid)->exists())
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Manage Activity</h5>

                    {{-- Post Activity Button --}}
                    <a href="{{ route('club.activity.create', $club) }}" class="btn btn-success w-100 mb-2">
                        <i class="bi bi-plus-circle"></i> Post New Activity
                    </a>

                    {{-- Manage Activities --}}
                    <a href="{{ route('club.activity.manage', $club) }}" class="btn btn-primary w-100 mb-2">
                        <i class="bi bi-list-task"></i> Manage Activities
                    </a>

                    {{-- View Proposals --}}
                    <a href="{{ route('proposals.index', $club) }}" class="btn btn-secondary w-100">
                        <i class="bi bi-eye"></i> View Proposals
                    </a>
                </div>
            </div>
            @endif
            @endauth
        </div>

        {{-- Right Column: Activities Carousel --}}
        <div class="col-md-8">
            @if($activities->count())
            <div id="activityCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @foreach($activities as $index => $activity)
                        <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                            <div class="card mb-3 shadow-sm">
                                <div class="card-header">
                                    <span class="badge {{ $activity->isannouncement ? 'bg-info' : 'bg-success' }}">
                                        {{ $activity->isannouncement ? 'Announcement' : 'Activity' }}
                                    </span>
                                    {{ $activity->activity_title }}
                                </div>
                                <div class="card-body">
                                    @if($activity->image_path)
                                        <img src="{{ asset('storage/' . $activity->image_path) }}" alt="Activity Image" class="img-fluid mb-3 rounded">
                                    @endif
                                    <p class="text-muted small">Posted on: {{ $activity->activity_date->format('F j, Y \a\t g:i A') }}</p>
                                    <p>{!! nl2br(e($activity->activity_desc)) !!}</p>

                                    @auth
                                        @php
                                            $user = auth()->user();
                                            $membership = $club->memberships->firstWhere('student_id', $user->userid);
                                            $isHighCommittee = $membership && $membership->status === 'approved' && $membership->is_comStudent;
                                            $isAdvisor = $user->advisedClubs()->where('clubid', $club->clubid)->exists();
                                        @endphp

                                        {{-- Professional Action Buttons --}}
                                        <div class="d-flex gap-2 mt-3 flex-wrap">
                                            @if($isAdvisor || ($membership && $membership->status === 'approved'))
                                                <a href="{{ route('activities.comments.index', $activity) }}" class="btn btn-outline-primary flex-grow-1">
                                                    <i class="bi bi-chat-dots-fill me-1"></i> Comments ({{ $activity->comments->count() }})
                                                </a>
                                            @endif

                                            @if($isAdvisor)
                                                <form action="{{ route('club.activity.destroy', ['club' => $club->clubid, 'activity' => $activity->activityid]) }}" method="POST" class="flex-grow-1">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger w-100">
                                                        <i class="bi bi-trash me-1"></i> Delete
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Carousel Controls --}}
                <button class="carousel-control-prev" type="button" data-bs-target="#activityCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#activityCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>

            {{-- Bootstrap 5 Pagination --}}
            <div class="d-flex justify-content-center mt-3">
                {{ $activities->links('pagination::bootstrap-5') }}
            </div>
            @else
                <p class="text-center text-muted">No activities posted yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection
