@extends('layouts.app')
@section('title', 'Create Account — FitFlow')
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
    max-width: 480px;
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
        <p class="auth-sub">Create your account and start moving</p>

        @if($errors->any())
            <div class="flash flash-error mb-3">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="grid-2" style="gap:1rem;">
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Juan dela Cruz" required autofocus>
                </div>
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="juan@company.com" required>
                </div>
            </div>
            <div class="grid-2" style="gap:1rem;">
                <div class="form-group">
                    <label class="form-label">Company / School</label>
                    <input type="text" name="company" class="form-control" value="{{ old('company') }}" placeholder="Acme Corp">
                </div>
                <div class="form-group">
                    <label class="form-label">Job Title</label>
                    <input type="text" name="job_title" class="form-control" value="{{ old('job_title') }}" placeholder="Software Engineer">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Min. 8 characters" required>
            </div>
            <div class="form-group">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password" required>
            </div>
            <button type="submit" class="btn btn-primary w-full" style="justify-content:center;">Create Account →</button>
            <p class="text-muted text-sm mt-2" style="text-align:center;">You'll complete your health profile after signing up</p>
        </form>

        <div class="auth-switch">
            Already have an account? <a href="{{ route('login') }}">Sign in</a>
        </div>
    </div>
</div>
@endsection
