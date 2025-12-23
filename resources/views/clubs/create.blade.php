@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        @auth
            @if(Auth::user()->isStudent())
                <a href="{{ route('club.proposals') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-file-earmark-text me-1"></i> My Proposals
                </a>
            @endif
        @endauth
        <a href="{{ route('club.index') }}" class="btn btn-outline-primary">
           <i class="bi bi-arrow-left-circle"></i> Back to Clubs
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Propose a New Club</h3>
                </div>
                <div class="card-body">
                    <!-- Display error or success messages -->
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <!-- Club proposal form -->
                    <form method="POST" action="{{ route('club.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Club Name</label>
                            <input type="text" name="clubname" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Club Description</label>
                            <textarea name="clubdesc" class="form-control" rows="4" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Club Banner (optional)</label>
                            <input type="file" name="club_banner" class="form-control" accept="image/*">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Club Image (optional)</label>
                            <input type="file" name="club_image" class="form-control" accept="image/*">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Proposal PDF</label>
                            <input type="file" name="proposal" class="form-control" accept="application/pdf">
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-send me-1"></i> Submit Proposal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
