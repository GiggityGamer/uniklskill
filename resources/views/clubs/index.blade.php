@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Clubs</h2>

    @auth
        {{-- Student actions --}}
        @if($role === 'student')
            <div class="mb-4 d-flex flex-wrap gap-2">
                <a href="{{ route('club.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Propose New Club
                </a>
                <a href="{{ route('club.proposals') }}" class="btn btn-secondary">
                    <i class="bi bi-file-earmark-text"></i> My Proposals
                </a>
                <a href="{{ route('club.other') }}" class="btn btn-info">
                    <i class="bi bi-collection"></i> Join Other Clubs
                </a>

                {{-- Student Search Form --}}
                <form action="{{ route('club.index') }}" method="GET" class="ms-auto d-flex">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control me-2" placeholder="Search clubs...">
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>
        @endif

        {{-- Admin / Secretary actions --}}
        @if(in_array($role, ['admin', 'secretary']))
            <div class="mb-4 d-flex justify-content-between align-items-center">
                <a href="{{ route('club.proposals.manage') }}" class="btn btn-secondary">View Club Proposals</a>

                {{-- Search Form --}}
                <form action="{{ route('club.index') }}" method="GET" class="d-flex">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control me-2" placeholder="Search clubs...">
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>
        @endif
    @endauth

    {{-- Student: Joined Clubs --}}
    @if($role === 'student')
        <h4 class="mt-4">My Joined Clubs</h4>

        @php
            $search = request('search');
            $filteredClubs = $joinedClubs->filter(function($club) use ($search) {
                if(!$search) return true;
                return stripos($club->clubname, $search) !== false;
            });
        @endphp

        <ul class="list-group mb-4">
            @forelse($filteredClubs as $club)
                @php
                    $membership = $club->memberships->first();
                @endphp
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <h5>
                            {{ $club->clubname }}
                            @if($membership->status === 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($membership->status === 'approved' && $membership->is_comStudent)
                                <span class="badge bg-info text-dark">High Committee</span>
                            @elseif($membership->status === 'approved' && !$membership->is_comStudent)
                                <span class="badge bg-secondary">
                                    <i class="bi bi-people-fill"></i> Members
                                </span>
                            @endif
                        </h5>
                        <p>{{ $club->clubdesc }}</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('club.show', $club) }}" class="btn btn-info btn-sm">View</a>
                    </div>
                </li>
            @empty
                <li class="list-group-item text-center text-muted">
                    @if($search)
                        No clubs found with the name "{{ $search }}".
                    @else
                        You have not joined any clubs yet.
                    @endif
                </li>
            @endforelse
        </ul>

        @if($joinedClubs->lastPage() > 1)
            <div class="d-flex justify-content-center mb-4">
                {{ $joinedClubs->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        @endif

    {{-- Club Advisor --}}
    @elseif($role === 'clubAdvisor')
        <h4 class="mt-4">My Clubs</h4>
        <ul class="list-group mb-4">
            @forelse($clubs_to_show as $club)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <h5>{{ $club->clubname }} <span class="badge bg-primary">Advisor</span></h5>
                        <p>{{ $club->clubdesc }}</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('club.show', $club) }}" class="btn btn-info btn-sm">View</a>
                    </div>
                </li>
            @empty
                <li class="list-group-item text-muted">You are not advising any clubs.</li>
            @endforelse
        </ul>

        @if($clubs_to_show->lastPage() > 1)
            <div class="d-flex justify-content-center mb-4">
                {{ $clubs_to_show->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        @endif

    {{-- Admin / Secretary / Guest --}}
    @else
        {{-- Guest Search Form --}}
        @guest
            <div class="mb-4 d-flex justify-content-end">
                <form action="{{ route('club.index') }}" method="GET" class="d-flex">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control me-2" placeholder="Search clubs...">
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>
        @endguest

        <ul class="list-group mb-4">
            @forelse($clubs_to_show as $club)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <h5>{{ $club->clubname }}</h5>
                        <p>{{ $club->clubdesc }}</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('club.show', $club) }}" class="btn btn-info btn-sm">View</a>

                        @auth
                            @if($role === 'admin')
                                <form action="{{ route('club.delete', $club) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure you want to delete this club?');">
                                        Delete
                                    </button>
                                </form>
                            @endif
                        @endauth

                        @guest
                            <button class="btn btn-secondary btn-sm" disabled>Login to Join</button>
                        @endguest
                    </div>
                </li>
            @empty
                <li class="list-group-item text-center text-muted">
                    @if(request('search'))
                        No clubs found with the name "{{ request('search') }}".
                    @else
                        No approved clubs found.
                    @endif
                </li>
            @endforelse
        </ul>

        @if($clubs_to_show->lastPage() > 1)
            <div class="d-flex justify-content-center mb-4">
                {{ $clubs_to_show->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        @endif
    @endif
</div>
@endsection
