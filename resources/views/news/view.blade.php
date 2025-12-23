@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm p-4">
        <h2>{{ $news->title }}</h2>
        <small class="text-muted mb-3 d-block">Posted on {{ \Carbon\Carbon::parse($news->posted_at)->format('d M Y H:i') }}</small>

        @if($news->image_path)
            <img src="{{ asset('storage/'.$news->image_path) }}" class="img-fluid rounded mb-3" alt="News Image" style="max-height:500px; object-fit:contain;">
        @endif

        <div class="news-content mb-3">
            {!! nl2br(e($news->description)) !!}
        </div>

        <div class="d-flex gap-2">
            @if($role === 'admin')
                <a href="{{ route('news.edit', $news->news_id) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('news.destroy', $news->news_id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">Delete</button>
                </form>
            @endif
            <a href="{{ route('news.index') }}" class="btn btn-secondary">Back to News</a>
        </div>
    </div>
</div>
@endsection
