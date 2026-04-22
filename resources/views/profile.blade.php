@extends('layouts.app')
@section('title', 'Profile - AI TravelMate')
@section('content')
<section class="page page-padding">
    <header class="topbar">
        <div>
            <p class="eyebrow">Profile</p>
            <h1>Your travel dashboard</h1>
        </div>
    </header>

    <div class="profile-card glass-card">
        <div class="avatar">✈</div>
        <h2 id="profileName">Traveler</h2>
        <p id="profileEmail" class="muted">Sign in with Firebase to see your account email.</p>
        <div class="stats-grid three">
            <div><span>Trips</span><strong id="tripCount">0</strong></div>
            <div><span>Journal</span><strong id="journalCount">0</strong></div>
            <div><span>Status</span><strong id="authStatus">Guest</strong></div>
        </div>
        <button id="logoutBtn" class="btn-primary">Logout</button>
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/profile.js') }}"></script>
@endpush
