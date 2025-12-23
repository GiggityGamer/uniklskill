@extends('layouts.app')

@section('content')
<style>
    /* Small arrows for pagination */
    .pagination .page-item:first-child .page-link,
    .pagination .page-item:last-child .page-link {
        padding: 0.25rem 0.4rem !important;
        font-size: 0.75rem !important;
    }
    .pagination .page-link {
        padding: 0.5rem 0.75rem;
    }
</style>

<div class="container mt-5">
    <h2 class="mb-4">Available Clubs</h2>

    @auth
        @if(Auth::user()->isStudent())
            <div class="mb-4 d-flex flex-wrap gap-2">
                <a href="{{ route('club.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Propose New Club
                </a>
                <a href="{{ route('club.proposals') }}" class="btn btn-secondary">
                    <i class="bi bi-file-earmark-text"></i> My Proposals
                </a>
                <a href="{{ route('club.index') }}" class="btn btn-info">
                    <i class="bi bi-people"></i> Joined Clubs
                </a>
            </div>
        @endif
    @endauth

    {{-- Search form --}}
    <form method="GET" action="{{ route('club.other') }}" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search clubs..."
                   value="{{ request('search') }}">
            <button type="submit" class="btn btn-outline-primary">Search</button>
        </div>
    </form>

    @php
        $search = request('search');
        $filteredClubs = $notJoinedClubs->filter(function($club) use ($search) {
            if (!$search) return true; // no search, show all
            return stripos($club->clubname, $search) !== false;
        });
    @endphp

    <ul class="list-group mb-4">
        @forelse($filteredClubs as $club)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <h5>{{ $club->clubname }}</h5>
                    <p>{{ $club->clubdesc }}</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('club.show', $club) }}" class="btn btn-info btn-sm">View</a>
                    <form method="POST" action="{{ route('club.join') }}" class="d-inline">
                        @csrf
                        <input type="hidden" name="clubid" value="{{ $club->clubid }}">
                        <button type="submit" class="btn btn-success btn-sm">Join</button>
                    </form>
                </div>
            </li>
        @empty
            <li class="list-group-item text-center text-muted">
                @if($search)
                    No clubs found with the name "{{ $search }}".
                @else
                    You have already joined all available clubs.
                @endif
            </li>
        @endforelse
    </ul>

    {{-- Pagination --}}
    @if($notJoinedClubs instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div class="d-flex justify-content-center mb-4">
            {{ $notJoinedClubs->appends(['search' => request('search')])->links() }}
        </div>
    @endif
</div>
@endsection
