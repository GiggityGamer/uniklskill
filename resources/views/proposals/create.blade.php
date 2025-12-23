@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Club Activity Proposal</h4>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form id="proposalForm" action="{{ route('proposals.store', $club) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Proposal Title</label>
                    <input type="text" name="proposal_title" class="form-control" value="{{ old('proposal_title') }}" required>
                    @error('proposal_title') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Proposal Description</label>
                    <textarea name="proposal_desc" class="form-control" rows="5" required>{{ old('proposal_desc') }}</textarea>
                    @error('proposal_desc') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Proposal Date</label>
                    <input type="date" name="proposal_date" class="form-control" value="{{ old('proposal_date') }}" required>
                    @error('proposal_date') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Attach Proposal (PDF only)</label>
                    <input type="file" name="proposal_pdf" class="form-control" accept=".pdf" required>
                    @error('proposal_pdf') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Attach Image (Optional)</label>
                    <input type="file" name="proposal_image" class="form-control" accept="image/*">
                    @error('proposal_image') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">Submit Proposal</button>
                    <a href="{{ route('proposals.index', $club) }}" class="btn btn-info">View My Submitted Proposals</a>
                    <a href="{{ route('club.show', $club->clubid) }}" class="btn btn-secondary">Back to Club Page</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
