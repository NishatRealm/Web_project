@extends('layouts.app')
@section('title', 'Journal - AI TravelMate')
@section('content')
<section class="page page-padding">
    <header class="topbar">
        <div>
            <p class="eyebrow">Journal</p>
            <h1>Save your memories</h1>
        </div>
    </header>

    <div class="two-col">
        <form id="journalForm" class="glass-card form-card stack-md">
            <input type="text" id="journalTitle" placeholder="Entry title" required>
            <textarea id="journalContent" rows="8" placeholder="Write about your trip..."></textarea>
            <button class="btn-primary full" type="submit">Add entry</button>
            <p class="muted small">Stored in Firestore if Firebase is configured, otherwise in localStorage.</p>
        </form>

        <div class="glass-card result-card">
            <div class="row between">
                <h3>Your entries</h3>
                <button id="refreshJournalBtn" class="btn-secondary" type="button">Refresh</button>
            </div>
            <div id="journalList" class="journal-list"></div>
        </div>
    </div>
</section>

@push('scripts')
<script src="{{ asset('js/journal.js') }}"></script>
@endpush
@endsection
