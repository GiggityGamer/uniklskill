@extends('layouts.app')

@section('title', 'Main Page')

@section('content')
<style>
    /* HERO SECTION */
    .hero-section {
        background: linear-gradient(135deg, #d98a26, #f5b14b);
        color: white;
        padding: 120px 20px;
        text-align: center;
        border-radius: 10px;
    }

    .hero-section h1 {
        font-size: 3rem;
        font-weight: 800;
    }

    .hero-section p {
        font-size: 1.3rem;
        margin: 15px 0 30px 0;
    }

    .hero-section .btn {
        padding: 12px 30px;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 30px;
        transition: all 0.3s ease;
    }

    .hero-section .btn:hover {
        transform: translateY(-3px);
        background-color: #fff !important;
        color: #d98a26 !important;
    }

    /* ANNOUNCEMENTS SECTION */
    .announcements-section {
        background: #f8f8f8;
        padding: 60px 20px;
        border-radius: 10px;
        margin-bottom: 60px; /* Added gap between announcement and footer */
    }

    .announcement-scrollable {
        max-height: 350px; /* Medium height for scrolling container */
        overflow-y: auto;
        padding-right: 10px;
    }

    /* Custom scrollbar */
    .announcement-scrollable::-webkit-scrollbar {
        width: 8px;
    }

    .announcement-scrollable::-webkit-scrollbar-thumb {
        background-color: #d98a26;
        border-radius: 4px;
    }

    .announcement-scrollable::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    /* Announcement card styles */
    .announcement-item {
        padding: 15px 20px; /* Medium padding */
        border-bottom: 1px solid #ddd;
        border-radius: 8px; /* Rounded corners */
        transition: background 0.2s, transform 0.2s;
        background: #fff;
        margin-bottom: 12px; /* Gap between cards */
    }

    .announcement-item:hover {
        background: #fff3e0;
        transform: translateY(-2px);
    }

    .announcement-item:last-child {
        margin-bottom: 0;
    }

    .announcement-item h5 {
        margin: 0 0 5px 0;
        font-size: 1.15rem; /* Medium title font */
        font-weight: 600;
    }

    .announcement-item small {
        font-size: 0.85rem; /* Medium small text */
        color: #777;
    }

    .announcement-item a {
        color: #0d6efd;
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .hero-section h1 {
            font-size: 2rem;
        }
        .hero-section p {
            font-size: 1rem;
        }
    }
</style>

<!-- HERO SECTION -->
<div class="hero-section mb-5">
    <h1>Welcome to UniKLSKILL</h1>
    <p>Where knowledge is applied.</p>
    <a href="{{ route('club.index') }}" class="btn btn-light text-dark">Join a Club Now</a>
</div>

<!-- ANNOUNCEMENTS SECTION -->
<div class="announcements-section">
    <h2 class="text-center mb-4">Announcements</h2>

    <div class="announcement-scrollable">
        @if($announcements->count() > 0)
            @foreach($announcements as $announcement)
                <div class="announcement-item shadow-sm">
                    <h5>{{ htmlspecialchars($announcement->title) }}</h5>
                    <small>
                        Posted {{ \App\Helpers\DateHelper::timeAgo($announcement->posted_at) }} -
                        <a href="{{ route('news.view', $announcement->news_id) }}">View Details</a>
                    </small>
                </div>
            @endforeach
        @else
            <p class="text-center text-muted">No announcements available.</p>
        @endif
    </div>
</div>
@endsection
