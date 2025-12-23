@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Edit Mark</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('merits.updateMark') }}" method="POST">
        @csrf

        <input type="hidden" name="membership_id" value="{{ $type === 'membership' ? $record->membership_id : '' }}">
        <input type="hidden" name="proposal_id" value="{{ $type === 'proposal' ? $record->proposalid : '' }}">

        <div class="mb-3">
            <label class="form-label">Type:</label>
            <input type="text" class="form-control" value="{{ ucfirst($type) }}" disabled>
        </div>

        <div class="mb-3">
            <label class="form-label">Club:</label>
            <input type="text" class="form-control" value="{{ $record->club->clubname ?? 'N/A' }}" disabled>
        </div>

        @if($type === 'membership')
            <div class="mb-3">
                <label class="form-label">Student:</label>
                <input type="text" class="form-control" value="{{ $record->student->name ?? 'N/A' }}" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label">Position:</label>
                <input type="text" class="form-control" value="{{ $record->is_comStudent ? 'Committee (Exco)' : 'Member' }}" disabled>
            </div>
        @elseif($type === 'proposal')
            <div class="mb-3">
                <label class="form-label">Student:</label>
                <input type="text" class="form-control" value="{{ $record->student->name ?? 'N/A' }}" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label">Title:</label>
                <input type="text" class="form-control" value="{{ $record->proposal_title ?? '' }}" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label">Description:</label>
                <textarea class="form-control" rows="3" disabled>{{ $record->proposal_desc ?? '' }}</textarea>
            </div>
        @endif

        <div class="mb-3">
            <label for="mark" class="form-label">Mark:</label>
            <input type="number" name="mark" id="mark" class="form-control" min="0" value="{{ $record->mark ?? '' }}" required>
            @error('mark')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Save</button>
        <a href="{{ route('merits.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
