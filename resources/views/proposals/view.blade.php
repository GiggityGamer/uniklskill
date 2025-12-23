@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Proposals for {{ $club->clubname }}</h2>

        @auth
            @if(auth()->user()->advisedClubs()->where('clubid', $club->clubid)->exists())
                <a href="{{ route('club.activity.create', $club) }}" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Post New Activity
                </a>
            @endif
        @endauth
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($proposals->isEmpty())
        <div class="alert alert-info text-center">
            No proposals have been submitted yet.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>PDF</th>

                        {{-- ✅ SHOW ACTION HEADER ONLY IF ANY PENDING --}}
                        @if($proposals->where('status', 'pending')->count() > 0)
                            <th class="text-center">Actions</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @foreach($proposals as $proposal)
                        <tr>
                            <td>{{ $proposal->proposal_title }}</td>
                            <td>{{ Str::limit($proposal->proposal_desc, 80) }}</td>
                            <td>{{ \Carbon\Carbon::parse($proposal->proposal_date)->format('F j, Y') }}</td>

                            <td>
                                <span class="badge
                                    @if($proposal->status === 'approved') bg-success
                                    @elseif($proposal->status === 'pending') bg-warning text-dark
                                    @else bg-danger
                                    @endif">
                                    {{ ucfirst($proposal->status) }}
                                </span>
                            </td>

                            <td>
                                @if($proposal->pdf_path)
                                    <a href="{{ asset('storage/' . $proposal->pdf_path) }}"
                                       target="_blank"
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-file-earmark-pdf"></i> PDF
                                    </a>
                                @endif
                            </td>

                            {{-- ✅ ACTIONS ONLY FOR PENDING + ADVISOR --}}
                            @if($proposal->status === 'pending' && auth()->user()->isAdvisorOf($club))
                                <td class="text-center">
                                    <form action="{{ route('proposals.approve', [$club->clubid, $proposal->proposalid]) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-success btn-sm">
                                            <i class="bi bi-check-circle"></i> Approve
                                        </button>
                                    </form>

                                    <form action="{{ route('proposals.reject', [$club->clubid, $proposal->proposalid]) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-x-circle"></i> Reject
                                        </button>
                                    </form>
                                </td>
                            @elseif($proposals->where('status', 'pending')->count() > 0)
                                {{-- keeps table alignment --}}
                                <td class="text-center text-muted">—</td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="mt-3">
        <a href="{{ route('club.show', $club->clubid) }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left-circle"></i> Back to Club Page
        </a>
    </div>
</div>
@endsection
