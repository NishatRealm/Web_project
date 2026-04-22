@extends('layouts.app')
@section('title', 'Chat - AI TravelMate')
@section('content')
<section class="page page-padding">
    <header class="topbar">
        <div>
            <p class="eyebrow">AI Assistant</p>
            <h1>Ask travel questions</h1>
        </div>
    </header>

    <div class="glass-card chat-shell">
        <div id="chatMessages" class="chat-messages">
            <div class="bubble bot">Hi! I’m your AI travel buddy. Ask about destinations, budgets, food, or itineraries.</div>
        </div>
        <form id="chatForm" class="chat-input-row">
            <input type="text" name="message" id="chatInput" placeholder="Ask anything about travel..." required>
            <button type="submit" class="btn-primary">Send</button>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/chat.js') }}"></script>
@endpush
