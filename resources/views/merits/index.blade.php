@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Club Memberships & Activities</h2>

    {{-- Search for admin/secretary --}}
    @if(in_array($role, ['admin','secretary']))
        <form method="get" class="d-flex mb-3">
            <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control"
                   placeholder="Search by Club, Student or Proposal">
            <button type="submit" class="btn btn-primary ms-2">Search</button>
        </form>
    @endif

    <ul class="nav nav-tabs">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#members">Club Members</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#activities">Club Activities</button>
        </li>
    </ul>

    <div class="tab-content mt-3">

        {{-- MEMBERSHIP TAB --}}
        <div class="tab-pane fade show active" id="members">
            @php $hasMembers = false; @endphp
            <table class="table table-bordered table-striped text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Club</th>
                        @if(in_array($role,['admin','secretary']))<th>Student</th>@endif
                        <th>Position</th>
                             <th>Start Date</th>
                        <th>Mark</th>
                        <th>Total Merit</th>
                   
                        @if(in_array($role,['admin','secretary']))<th>Action</th>@endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($memberships as $m)
                        @if(in_array($role, ['admin','secretary']) && ($m->mark !== null && $m->mark != 0))
                            @continue
                        @endif
                        @if(!$m->approved_at)
                            @continue
                        @endif

                        @php $hasMembers = true; @endphp
                        <tr>
                            <td>{{ $m->club->clubname ?? 'N/A' }}</td>
                            @if(in_array($role,['admin','secretary']))<td>{{ $m->student->name ?? 'N/A' }}</td>@endif
                            <td>
                                @if($m->is_comStudent)
                                    <span class="badge bg-success">Committee (Exco)</span>
                                @else
                                    Member
                                @endif
                            </td>
                                        <td>{{ \Carbon\Carbon::parse($m->approved_at)->format('d/m/Y') }}</td>
                            <td>{{ $m->mark ?? 'Pending' }}</td>
                            <td>
                                @if($m->total_merit !== null)
                                    <span class="fw-bold">{{ $m->total_merit }}</span>
                                @else
                                    Pending
                                @endif
                            </td>
                
                            @if(in_array($role,['admin','secretary']))
                                <td>
                                    <a href="{{ route('merits.edit', ['type' => 'membership', 'id' => $m->membership_id]) }}"
                                       class="btn btn-primary btn-sm">Edit</a>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @unless($hasMembers)
                <div class="alert alert-info">No memberships available for marking.</div>
            @endunless
        </div>

        {{-- ACTIVITY TAB --}}
        <div class="tab-pane fade" id="activities">
            @php $hasActivities = false; @endphp
            <table class="table table-bordered table-striped text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Club</th>
                        @if(in_array($role,['admin','secretary']))<th>Student</th>@endif
                        <th>Title</th>
                        <th>Description</th>
                        <th>Date</th>
                        <th>PDF</th>
                        <th>Mark</th>
                        <th>Total Merit</th>
                        @if(in_array($role,['admin','secretary','sdcl']))<th>Action</th>@endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($activities as $a)
                        @if(in_array($role, ['admin','secretary']) && ($a->mark !== null && $a->mark != 0))
                            @continue
                        @endif
                        @if($a->status !== 'approved')
                            @continue
                        @endif

                        @php $hasActivities = true; @endphp
                        <tr>
                            <td>{{ $a->club->clubname ?? 'N/A' }}</td>
                            @if(in_array($role,['admin','secretary']))<td>{{ $a->student->name ?? 'N/A' }}</td>@endif
                            <td>{{ $a->proposal_title }}</td>
                            <td>{{ $a->proposal_desc }}</td>
                            <td>{{ \Carbon\Carbon::parse($a->proposal_date)->format('d/m/Y') }}</td>
                            <td>
                                @if($a->pdf_path)
                                    <a href="{{ asset('storage/' . $a->pdf_path) }}" 
                                       class="btn btn-sm btn-outline-secondary" 
                                       download="{{ $a->proposal_title }}.pdf">
                                       Download PDF
                                    </a>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>{{ $a->mark ?? 'Pending' }}</td>
                            <td>
                                @if($a->total_merit !== null)
                                    <span class="fw-bold text-primary">{{ $a->total_merit }}</span>
                                @else
                                    Pending
                                @endif
                            </td>
                            @if(in_array($role,['admin','secretary','sdcl']))
                                <td>
                                    <a href="{{ route('merits.edit', ['type' => 'proposal', 'id' => $a->proposalid]) }}"
                                       class="btn btn-primary btn-sm">Edit</a>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @unless($hasActivities)
                <div class="alert alert-info">No activities available for marking.</div>
            @endunless
        </div>

    </div>
</div>
@endsection
