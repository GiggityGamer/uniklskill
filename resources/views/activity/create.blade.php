@extends('layouts.app')

@section('content')
<div class="container mt-5">
    {{-- Top Buttons: Back to Club + View Proposals --}}
    <div class="mb-3 d-flex gap-2">
        <a href="{{ route('club.show', $club) }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left-circle"></i> Back to {{ $club->clubname }}
        </a>
        <a href="{{ route('proposals.index', $club) }}" class="btn btn-primary">
            <i class="bi bi-eye"></i> View Proposals
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Post a New Activity</h4>
        </div>
        <div class="card-body">
            @auth
                @if(auth()->user()->advisedClubs()->where('clubid', $club->clubid)->exists())
                    <!-- Only club advisors of this club can see this form -->
                    <form action="{{ route('club.activity.store', $club) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="title" class="form-label">Activity Title</label>
                            <input type="text" class="form-control" id="title" name="title"
                                   value="{{ old('title') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3" required>{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="isannouncement" class="form-label">Post Type</label>
                            <select class="form-select" id="isannouncement" name="isannouncement" required>
                                <option value="0" {{ old('isannouncement') === '0' ? 'selected' : '' }}>Club Activity</option>
                                <option value="1" {{ old('isannouncement') === '1' ? 'selected' : '' }}>Announcement</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Image (Optional)</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check-circle"></i> Post
                        </button>
                    </form>
                @else
                    <div class="alert alert-danger mt-3">
                        Only club advisors can post new activities.
                    </div>
                @endif
            @endauth

            @guest
                <div class="alert alert-warning mt-3">
                    Please <a href="{{ route('auth.login') }}">login</a> to post a new club activity.
                </div>
            @endguest
        </div>
    </div>
</div>
@endsection
