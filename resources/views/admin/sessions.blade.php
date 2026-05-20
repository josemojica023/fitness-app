{{-- admin/sessions.blade.php --}}
@extends('layouts.app')
@section('title', 'Sessions Log — Admin')
@section('styles')
<style>
.admin-layout { display:grid; grid-template-columns:220px 1fr; gap:2rem; align-items:start; }
.admin-nav a { display:block; padding:0.6rem 1rem; border-radius:var(--radius-sm); text-decoration:none; color:var(--text2); font-size:0.88rem; font-weight:500; transition:all var(--transition); margin-bottom:0.2rem; }
.admin-nav a:hover { background:var(--dark3); color:var(--lime); }
.admin-nav a.active { background:rgba(200,241,53,0.1); color:var(--lime); }
.admin-nav-section { font-size:0.68rem; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; color:var(--muted); padding:0.75rem 1rem 0.25rem; }
@media (max-width:900px) { .admin-layout { grid-template-columns:1fr; } }
</style>
@endsection
@section('content')
<div class="container page">
    <div class="admin-layout">
        <div class="admin-nav card" style="padding:0.75rem;">
            <div class="admin-nav-section">Overview</div>
            <a href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
            <a href="{{ route('admin.reports') }}">📈 Reports</a>
            <div class="admin-nav-section">Content</div>
            <a href="{{ route('admin.trainings') }}">🏋️ Trainings</a>
            <a href="{{ route('admin.trainings.create') }}">+ Add Training</a>
            <div class="admin-nav-section">Users</div>
            <a href="{{ route('admin.users') }}">👥 All Users</a>
            <a href="{{ route('admin.sessions') }}" class="active">📋 Sessions Log</a>
        </div>
        <div>
            <h1 class="syne mb-4" style="font-size:1.5rem; font-weight:800;">All Sessions ({{ $sessions->total() }})</h1>
            <div class="card">
                <div style="overflow-x:auto;">
                    <table class="table">
                        <thead>
                            <tr><th>User</th><th>Exercise</th><th>Date</th><th>Hour</th><th>Duration</th><th>Calories</th><th>Status</th><th>Rating</th></tr>
                        </thead>
                        <tbody>
                            @foreach($sessions as $s)
                            <tr>
                                <td style="font-size:0.88rem; font-weight:600;">{{ $s->user?->name }}</td>
                                <td style="font-size:0.88rem;">{{ $s->training?->name }}</td>
                                <td style="font-size:0.82rem; color:var(--muted);">{{ $s->session_date->format('M j') }}</td>
                                <td style="font-size:0.82rem;">{{ $s->hour_slot }}:00</td>
                                <td style="font-size:0.88rem;">{{ $s->duration_formatted }}</td>
                                <td style="color:var(--lime); font-size:0.88rem;">{{ $s->calories_burned }}</td>
                                <td><span class="badge badge-{{ $s->status === 'completed' ? 'easy' : 'moderate' }}">{{ $s->status }}</span></td>
                                <td>{{ $s->rating ? str_repeat('★', $s->rating) : '—' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div style="padding:1rem 1.5rem;">{{ $sessions->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
