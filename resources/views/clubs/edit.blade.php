@extends('layouts.app')

@section('content')
@auth
    @php
        $membership = null;
        if(auth()->user()->role === 'student') {
            $membership = $club->memberships->firstWhere('student_id', auth()->user()->userid);
        }

        $canEdit = auth()->user()->role === 'admin' ||
                   auth()->user()->advisedClubs()->where('clubid', $club->clubid)->exists() ||
                   ($membership && $membership->status === 'approved' && $membership->is_comStudent);
    @endphp

    @if($canEdit)
        <div class="container mt-5">
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white text-center">
                    <h4 class="mb-0">Update Club Information</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('club.update', $club) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Club Name -->
                        <div class="mb-3">
                            <label for="clubname" class="form-label">Club Name</label>
                            <input type="text"
                                   name="clubname"
                                   id="clubname"
                                   class="form-control @error('clubname') is-invalid @enderror"
                                   value="{{ old('clubname', $club->clubname) }}"
                                   required>
                            @error('clubname')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Club Description -->
                        <div class="mb-3">
                            <label for="clubdesc" class="form-label">Club Description</label>
                            <textarea name="clubdesc"
                                      id="clubdesc"
                                      class="form-control @error('clubdesc') is-invalid @enderror"
                                      rows="4"
                                      required>{{ old('clubdesc', $club->clubdesc) }}</textarea>
                            @error('clubdesc')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Club Banner -->
                        <div class="mb-3">
                            <label class="form-label">Banner</label><br>
                            @if ($club->club_banner)
                                <img src="{{ asset('storage/' . $club->club_banner) }}"
                                     alt="Club Banner"
                                     class="mb-2 d-block rounded"
                                     style="width: 150px; height: 80px; object-fit: cover;">
                            @else
                                <p class="text-muted">No banner uploaded.</p>
                            @endif
                            <input type="file" name="club_banner" class="form-control @error('club_banner') is-invalid @enderror">
                            @error('club_banner')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Club Profile Image -->
                        <div class="mb-3">
                            <label class="form-label">Profile Image</label><br>
                            @if ($club->club_image)
                                <img src="{{ asset('storage/' . $club->club_image) }}"
                                     alt="Club Image"
                                     class="mb-2 d-block rounded"
                                     style="width: 100px; height: 100px; object-fit: cover;">
                            @else
                                <p class="text-muted">No profile image uploaded.</p>
                            @endif
                            <input type="file" name="club_image" class="form-control @error('club_image') is-invalid @enderror">
                            @error('club_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i> Update Club
                            </button>
                            <a href="{{ route('club.show', $club) }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left-circle"></i> Back to Club
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @else
        <div class="container mt-5">
            <div class="alert alert-danger text-center">
                You do not have permission to view this page.
            </div>
        </div>
    @endif
@endauth
@guest
    <div class="container mt-5">
        <div class="alert alert-warning text-center">
            Please <a href="{{ route('auth.login') }}">login</a> to access this page.
        </div>
    </div>
@endguest
@endsection
