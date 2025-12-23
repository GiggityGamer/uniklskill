@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Latest News</h2>
        @if (in_array($role, ['admin', 'secretary']))
            <a href="{{ route('news.create') }}" class="btn btn-primary">Add News</a>
        @endif
    </div>

    @if($news->isNotEmpty())
        @foreach ($news as $row)
            <div class="list-group mb-3 shadow-sm rounded">
                <div class="list-group-item d-flex align-items-start">
                    @if ($row->image_path)
                        <img src="{{ asset('storage/' . $row->image_path) }}" class="img-thumbnail me-3" style="width:100px; height:100px; object-fit:cover;">
                    @endif
                    <div class="flex-grow-1">
                        <small class="text-muted">Posted {{ \Carbon\Carbon::parse($row->posted_at)->diffForHumans() }}</small>
                        <h5 class="mt-1">{{ $row->title }}</h5>
                        <p class="mb-1 text-truncate" style="max-width:600px;">{{ $row->description }}</p>
                        <a href="{{ route('news.view', $row->news_id) }}">View Details</a>
                    </div>

                    @if (in_array($role, ['admin', 'secretary']))
                        <div class="ms-3 d-flex flex-column">
                            <a href="{{ route('news.edit', $row->news_id) }}" class="btn btn-sm btn-warning mb-1">Edit</a>
                            <form action="{{ route('news.destroy', $row->news_id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this news?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $news->links() }}
        </div>
    @else
        <div class="alert alert-info text-center mt-4">
            <i class="bi bi-info-circle"></i> No Announcements posted.
        </div>
    @endif
</div>
@endsection
