@extends('layouts.app')
@section('title', 'Sign Up - AI TravelMate')
@section('content')
<section class="auth-page hero-bg">
    <div class="auth-card glass-card">
        <p class="eyebrow">Join now</p>
        <h1>Create your account</h1>
        <p class="muted">Save itineraries, keep a travel journal, and chat with your AI travel buddy.</p>

        <form id="signupForm" class="stack-md">
            <input type="text" id="signupName" placeholder="Full name" required>
            <input type="email" id="signupEmail" placeholder="Email address" required>
            <input type="password" id="signupPassword" placeholder="Password" required>
            <input type="password" id="signupConfirmPassword" placeholder="Confirm password" required>
            <button type="submit" class="btn-primary full">Create account</button>
            <p id="signupError" class="error-text"></p>
        </form>

        <p class="muted center">Already registered? <a href="{{ route('login') }}">Login</a></p>
    </div>
</section>
@endsection
