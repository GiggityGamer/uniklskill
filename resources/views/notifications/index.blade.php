@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Notifications</h2>

    {{-- Flash message --}}
    @if(session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Actions --}}
    <div class="mb-3 d-flex gap-2">
        <form method="POST" action="{{ route('notifications.mark-read') }}">
            @csrf
            <button type="submit" class="btn btn-primary">
                Mark All as Read
            </button>
        </form>

        <form method="POST" action="{{ route('notifications.clear-all') }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                Clear All
            </button>
        </form>
    </div>

    {{-- Notifications list --}}
    <div class="list-group" style="max-height: 400px; overflow-y: auto;">

        @forelse($notifications as $notification)
            <div class="list-group-item {{ $notification->is_read ? '' : 'list-group-item-warning' }}">
                <div class="d-flex justify-content-between align-items-start">

                    {{-- Notification content (NOT clickable) --}}
                    <div>
                        <div class="fw-bold">{{ $notification->title }}</div>
                        <div class="text-truncate" style="max-width: 400px;">
                            {{ $notification->message }}
                        </div>
                        <small class="text-muted">
                            {{ $notification->created_at->format('d M Y, H:i') }}
                        </small>
                    </div>

                    {{-- Delete button --}}
                    <form action="{{ route('notifications.destroy', $notification->id) }}"
                          method="POST"
                          onsubmit="return confirm('Delete this notification?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            Delete
                        </button>
                    </form>

                </div>
            </div>
        @empty
            <div class="list-group-item text-center text-muted">
                No notifications yet.
            </div>
        @endforelse

    </div>
</div>
@endsection
