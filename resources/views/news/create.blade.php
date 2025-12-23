@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card p-4 shadow-sm">
        <h2 class="mb-3">{{ isset($news) ? 'Edit News' : 'Add News' }}</h2>

        {{-- Display validation errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ isset($news) ? route('news.update', $news->news_id) : route('news.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($news))
                @method('PUT')
            @endif

            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" 
                       value="{{ old('title', $news->title ?? '') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="5" required>{{ old('description', $news->description ?? '') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Image (Optional)</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                
                @if(isset($news) && $news->image_path)
                    <div class="mt-2">
                        <img src="{{ asset('storage/' . $news->image_path) }}" 
                             class="img-thumbnail" style="max-width:200px;">
                    </div>
                @endif
            </div>

            <button type="submit" class="btn btn-success">
                <i class="bi bi-check-circle"></i> {{ isset($news) ? 'Update News & Notify Users' : 'Create News & Notify Users' }}
            </button>
            <a href="{{ route('news.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
