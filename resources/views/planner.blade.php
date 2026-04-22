@extends('layouts.app')
@section('title', 'Planner - AI TravelMate')
@section('content')
<section class="page page-padding">
    <header class="topbar">
        <div>
            <p class="eyebrow">Planner</p>
            <h1>Build your itinerary</h1>
        </div>
    </header>

    <div class="two-col">
        <form id="plannerForm" class="glass-card form-card stack-md">
            <input type="text" name="location" placeholder="Destination e.g. Kyoto" required>
            <div class="split-2">
                <input type="number" name="days" min="1" max="30" placeholder="Days" required>
                <input type="number" name="people" min="1" max="20" placeholder="Travelers" required>
            </div>
            <input type="text" name="budget" placeholder="Budget e.g. $1200">
            <button class="btn-primary full" type="submit">Generate trip plan</button>
            <p class="muted small">Uses Groq if configured, otherwise returns a demo itinerary.</p>
        </form>

        <div class="glass-card result-card">
            <div class="row between">
                <h3>Generated itinerary</h3>
                <button id="savePlanBtn" class="btn-secondary" type="button">Save to Firestore</button>
            </div>
            <pre id="plannerResult" class="result-box">Your itinerary will appear here.</pre>
            <p id="plannerStatus" class="muted small"></p>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/planner.js') }}"></script>
@endpush
