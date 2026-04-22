@extends('layouts.app')
@section('title', 'Explore - AI TravelMate')
@section('content')
<section class="page page-padding">
    <header class="topbar">
        <div>
            <p class="eyebrow">Discover</p>
            <h1>Find your next adventure</h1>
        </div>
        <div class="pill">AI curated picks</div>
    </header>

    <article class="featured-card large glass-card" style="background-image:url('{{ $featured['image'] }}')">
        <div class="overlay"></div>
        <div class="featured-content">
            <span class="tag">Featured</span>
            <h2>{{ $featured['name'] }}, {{ $featured['country'] }}</h2>
            <p>{{ $featured['description'] }}</p>
            <a class="btn-primary" href="{{ route('destination.show', $featured['slug']) }}">View details</a>
        </div>
    </article>

    <div class="section-title-row">
        <h2>Trending destinations</h2>
    </div>

    <div class="card-grid">
        @foreach($destinations as $destination)
            <a href="{{ route('destination.show', $destination['slug']) }}" class="destination-card glass-card">
                <img src="{{ $destination['image'] }}" alt="{{ $destination['name'] }}">
                <div class="destination-body">
                    <div class="row between">
                        <span class="tag small">{{ $destination['category'] }}</span>
                        <span class="rating">★ {{ $destination['rating'] }}</span>
                    </div>
                    <h3>{{ $destination['name'] }}</h3>
                    <p class="muted">{{ $destination['country'] }}</p>
                    <p class="desc">{{ $destination['description'] }}</p>
                </div>
            </a>
        @endforeach
    </div>
</section>
@endsection
