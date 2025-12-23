@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Assign Advisor for Club: {{ $club->clubname }}</h2>

    <form method="POST" action="{{ route('club.assign.submit') }}">
        @csrf
        <input type="hidden" name="assign_club_id" value="{{ $club->clubid }}">

        <div class="mb-3">
            <label for="advisor_id" class="form-label">Select Club Advisor</label>
            <select name="advisor_id" id="advisor_id" class="form-select" required>
                <option value="">-- Select Advisor --</option>
                @foreach ($advisors as $advisor)
                    <option value="{{ $advisor->userid }}">{{ $advisor->name }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">Assign Advisor</button>
    </form>

    <a href="{{ route('club.manage') }}" class="btn btn-secondary mt-3">Back to Club Management</a>
</div>
@endsection
