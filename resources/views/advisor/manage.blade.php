@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2 class="mb-4">Advisor Management</h2>

    {{-- Top Back Button (only if coming from club page) --}}
    @if($backClub)
        <a href="{{ route('club.show', $backClub->clubid) }}"
           class="btn btn-secondary mb-3">
            ← Back to {{ $backClub->clubname }}
        </a>
    @endif

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Show small info bar --}}
    @if($backClub)
        <div class="alert alert-info">
            You are assigning an advisor for <strong>{{ $backClub->clubname }}</strong>.
        </div>
    @endif

    <!-- =======================
         TABS NAVIGATION
    =========================== -->
    <ul class="nav nav-tabs" id="advisorTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active"
                    id="club-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#clubTab"
                    type="button"
                    role="tab">
                Clubs & Advisors
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button class="nav-link"
                    id="assign-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#assignTab"
                    type="button"
                    role="tab">
                Assign Advisor
            </button>
        </li>
    </ul>

    <!-- =======================
         TABS CONTENT
    =========================== -->
    <div class="tab-content mt-3" id="advisorTabsContent">

        <!-- TAB 1: Clubs -->
        <div class="tab-pane fade show active"
             id="clubTab"
             role="tabpanel">

            <h4>Clubs & Assigned Advisors</h4>

            <table class="table table-bordered mt-3">
                <thead class="table-light">
                    <tr>
                        <th>Club Name</th>
                        <th>Current Advisor</th>
                        <th width="160">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clubs as $club)
                        <tr>
                            <td>{{ $club->clubname }}</td>

                            <td>
                                @if($club->advisor)
                                    {{ $club->advisor->name }}
                                @else
                                    <em class="text-muted">None assigned</em>
                                @endif
                            </td>

                            <td>

                                {{-- Unassign Button --}}
                                @if($club->advisor)
                                    <form method="POST"
                                          action="{{ route('advisors.destroy', $club->clubid) }}"
                                          style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm"
                                                onclick="return confirm('Unassign this advisor?')">
                                            Unassign
                                        </button>
                                    </form>
                                @endif
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>

        <!-- TAB 2: Assign Advisor -->
        <div class="tab-pane fade"
             id="assignTab"
             role="tabpanel">

            <h4>Assign an Advisor</h4>

            @if($availableAdvisors->count() === 0)
                <p class="text-muted mt-3">No available advisors.</p>
            @else
                <form method="POST"
                      action="{{ route('advisors.store') }}"
                      class="mt-3">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Select Club</label>
                        <select name="assign_club_id" class="form-control" required>
                            <option value="">-- Choose Club --</option>
                            @foreach($clubs as $club)
                                @if(!$club->advisor)
                                    <option value="{{ $club->clubid }}"
                                        {{ ($backClub && $backClub->clubid == $club->clubid) ? 'selected' : '' }}>
                                        {{ $club->clubname }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Select Advisor</label>
                        <select name="advisor_id" class="form-control" required>
                            <option value="">-- Choose Advisor --</option>

                            @foreach($availableAdvisors as $advisor)
                                <option value="{{ $advisor->userid }}">
                                    {{ $advisor->name }} ({{ $advisor->userid }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success w-100">
                        Assign Advisor
                    </button>
                </form>
            @endif
        </div>

    </div>

</div>
@endsection
