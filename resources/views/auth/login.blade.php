@extends('layouts.app')
@section('title', 'Sign In — FitFlow')
@section('styles')
<style>
.auth-wrap {
    min-height: calc(100vh - 64px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem 1.5rem;
    background: radial-gradient(ellipse 60% 50% at 50% 0%, rgba(200,241,53,0.05) 0%, transparent 70%);
}
.auth-card {
    background: var(--dark2);
    border: 1px solid var(--dark4);
    border-radius: var(--radius);
    padding: 2.5rem;
    width: 100%;
    max-width: 440px;
}
.auth-logo { font-family:'Syne',sans-serif; font-size:1.75rem; font-weight:800; margin-bottom:0.25rem; }
.auth-logo span { color: var(--lime); }
.auth-sub { color: var(--muted); font-size:0.9rem; margin-bottom:2rem; }
.auth-switch { text-align:center; margin-top:1.5rem; font-size:0.9rem; color: var(--muted); }
.auth-switch a { color: var(--lime); font-weight:600; text-decoration:none; }
</style>
@endsection
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-logo">Fit<span>Flow</span></div>
        <p class="auth-sub">Sign in to continue your movement journey</p>

        @if($errors->any())
            <div class="flash flash-error mb-3">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="you@company.com" required autofocus>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:1.5rem;">
                <input type="checkbox" name="remember" id="remember" style="accent-color: var(--lime);">
                <label for="remember" style="font-size:0.88rem; color: var(--text2);">Remember me</label>
            </div>
            <button type="submit" class="btn btn-primary w-full" style="justify-content:center;">Sign In →</button>
        </form>

        <div class="auth-switch">
            Don't have an account? <a href="{{ route('register') }}">Get started free</a>
        </div>
    </div>
</div>
@endsection
