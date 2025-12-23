@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <!-- Activity Post -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="mb-1">{{ $activity->club->clubname ?? 'Club' }}</h5>
            <small class="text-muted">Posted {{ $activity->activity_date->diffForHumans() }}</small>
            <p class="mt-3 fw-bold">{{ $activity->activity_title }}</p>
            <p>{{ $activity->activity_desc }}</p>
            @if($activity->image_path)
                <img src="{{ asset('storage/' . $activity->image_path) }}"
                     class="img-fluid rounded mb-2" alt="Activity Image">
            @endif
        </div>
        <div class="card-footer bg-light">
            <span class="text-muted">{{ $comments->count() }} Comments</span>
        </div>
    </div>

    <!-- Comments Feed -->
    <div class="mb-4">
        @forelse($comments as $comment)
            <div class="mb-3">
                <!-- Comment Bubble -->
                <div class="bg-light rounded p-3 shadow-sm">
                    <div class="d-flex justify-content-between">
                        <h6 class="mb-1">{{ $comment->user->name }}</h6>
                        <div class="d-flex align-items-center gap-2">
                            <small class="text-muted">{{ $comment->comment_date->diffForHumans() }}</small>
                            @auth
                                @if(auth()->user()->userid === $comment->userid)
                                    <!-- Delete button for owner -->
                                    <form action="{{ route('activities.comments.destroy', $comment->comment_id) }}"
                                          method="POST" onsubmit="return confirm('Are you sure you want to delete this comment?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    </div>
                    <p class="mb-2">{{ $comment->comment }}</p>
                    @if($comment->image_path)
                        <img src="{{ asset('storage/' . $comment->image_path) }}"
                             class="img-fluid rounded mb-2" style="max-height:200px;" alt="Comment Image">
                    @endif
                </div>
            </div>
        @empty
            <div class="alert alert-info text-center">
                No comments yet. Be the first to start the discussion!
            </div>
        @endforelse
    </div>

    <!-- Comment Input -->
    @auth
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('activities.comments.store', $activity->activityid) }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    <textarea name="comment" class="form-control mb-2" rows="2"
                              placeholder="Write a comment..." required></textarea>
                    @error('comment')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                    <div class="d-flex justify-content-between align-items-center">
                        <input type="file" name="image" class="form-control form-control-sm w-50" accept="image/*">
                        <button type="submit" class="btn btn-primary btn-sm">Post</button>
                    </div>
                    @error('image')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </form>
            </div>
        </div>
    @else
        <div class="alert alert-warning text-center">Please log in to post a comment.</div>
    @endauth

    <!-- Back to Club Page -->
    <div class="mt-3">
        <a href="{{ route('club.show', $activity->clubid) }}" class="btn btn-secondary">
            Back to Club Page
        </a>
    </div>
</div>
@endsection
