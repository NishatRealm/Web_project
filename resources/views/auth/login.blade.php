@extends('layouts.app')
@section('title', 'Login - AI TravelMate')
@section('content')
<section class="auth-page hero-bg">
    <div class="auth-card glass-card">
        <p class="eyebrow">Welcome back</p>
        <h1>AI TravelMate</h1>
        <p class="muted">Sign in to access your AI trip plans, journals, and travel assistant.</p>

        <form id="loginForm" class="stack-md">
            <input type="email" id="loginEmail" placeholder="Email address" required>
            <input type="password" id="loginPassword" placeholder="Password" required>
            <button type="submit" class="btn-primary full">Login</button>
            <p id="loginError" class="error-text"></p>
        </form>

        <p class="muted center">No account? <a href="{{ route('signup') }}">Create one</a></p>
    </div>
</section>
@endsection
