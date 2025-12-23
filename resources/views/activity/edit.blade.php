@extends('layouts.app')

@section('content')
<div class="container">
    <a href="{{ route('club.activity.manage', $club) }}" class="btn btn-secondary mb-3">
        <i class="bi bi-arrow-left-circle"></i> Back to Manage Activities
    </a>

    <h2>Edit Activity: {{ $activity->activity_title }}</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('club.activity.update', ['club' => $club, 'activity' => $activity]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $activity->activity_title) }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" rows="5" class="form-control" required>{{ old('description', $activity->activity_desc) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="isannouncement" class="form-label">Type</label>
            <select name="isannouncement" id="isannouncement" class="form-select" required>
                <option value="1" {{ $activity->isannouncement ? 'selected' : '' }}>Announcement</option>
                <option value="0" {{ !$activity->isannouncement ? 'selected' : '' }}>Activity</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Image (optional)</label>
            <input type="file" name="image" id="image" class="form-control">
            @if($activity->image_path)
                <img src="{{ asset('storage/' . $activity->image_path) }}" alt="Activity Image" class="img-fluid mt-2" style="max-width: 200px;">
            @endif
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Update Activity
        </button>
    </form>
</div>
@endsection
