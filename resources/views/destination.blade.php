@extends('layouts.app')
@section('title', $destination['name'].' - AI TravelMate')
@section('content')
<section class="page">
    <div class="detail-hero" style="background-image:url('{{ $destination['image'] }}')">
        <div class="overlay dark"></div>
        <div class="detail-content page-padding">
            <a href="{{ route('explore') }}" class="back-link">← Back</a>
            <span class="tag">{{ $destination['category'] }}</span>
            <h1>{{ $destination['name'] }}, {{ $destination['country'] }}</h1>
            <p>{{ $destination['description'] }}</p>
        </div>
    </div>

    <div class="page-padding two-col">
        <div class="glass-card stat-card">
            <h3>Quick facts</h3>
            <div class="stats-grid">
                <div><span>Rating</span><strong>{{ $destination['rating'] }}/5</strong></div>
                <div><span>Best time</span><strong>{{ $destination['best_time'] }}</strong></div>
                <div><span>Style</span><strong>{{ $destination['category'] }}</strong></div>
                <div><span>Ideal trip</span><strong>3 to 5 days</strong></div>
            </div>
        </div>
        <div class="glass-card stat-card">
            <h3>Highlights</h3>
            <ul class="check-list">
                <li>Beautiful photo spots and signature landmarks</li>
                <li>Food experiences and local hidden gems</li>
                <li>Budget and premium stay options</li>
                <li>Easy add to planner from this destination</li>
            </ul>
            <a href="{{ route('planner') }}" class="btn-primary full">Plan a trip here</a>
        </div>
    </div>
</section>
@endsection
