@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Back Button --}}
    <div class="mb-3">
        <a href="{{ route('club.show', $club) }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left-circle"></i> Back to {{ $club->clubname }}
        </a>
    </div>

    <h2 class="mb-4">Manage Activities for {{ $club->clubname }}</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($activities->count())
    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Image</th>
                <th>Type</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($activities as $activity)
                <tr>
                    <td>{{ $activity->activity_title }}</td>
                    <td>{{ Str::limit($activity->activity_desc, 50) }}</td>
                    <td>
                        @if($activity->image_path)
                            <img src="{{ Storage::url($activity->image_path) }}" style="max-width: 100px; max-height: 80px;">
                        @else
                            No image
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $activity->isannouncement ? 'bg-info' : 'bg-success' }}">
                            {{ $activity->isannouncement ? 'Announcement' : 'Activity' }}
                        </span>
                    </td>
                    <td>{{ $activity->activity_date->format('Y-m-d H:i') }}</td>
                    <td>
                        @auth
                            @php
                                $user = auth()->user();
                                // Check if user is the advisor for this club
                                $isAdvisor = $user->advisedClubs()->where('clubid', $club->clubid)->exists();
                            @endphp

                            {{-- Edit Button for Advisor Only --}}
                            @if($isAdvisor)
                                <a href="{{ route('club.activity.edit', ['club' => $club, 'activity' => $activity]) }}" class="btn btn-warning btn-sm mb-1">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                            @endif
                        @endauth

                        {{-- Delete Form --}}
                        <form action="{{ route('club.activity.destroy', ['club' => $club, 'activity' => $activity]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this activity?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm mb-1">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @else
        <p class="text-center text-muted">No activities have been posted yet.</p>
    @endif
</div>
@endsection
