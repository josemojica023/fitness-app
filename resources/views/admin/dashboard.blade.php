@extends('layouts.app')
@section('title', 'Admin Dashboard — FitFlow')
@section('styles')
<style>
.admin-layout { display:grid; grid-template-columns:220px 1fr; gap:2rem; align-items:start; }
.admin-nav { position:sticky; top:80px; }
.admin-nav a {
    display:block; padding:0.6rem 1rem; border-radius:var(--radius-sm);
    text-decoration:none; color:var(--text2); font-size:0.88rem; font-weight:500;
    transition:all var(--transition); margin-bottom:0.2rem;
}
.admin-nav a:hover { background:var(--dark3); color:var(--lime); }
.admin-nav a.active { background:rgba(200,241,53,0.1); color:var(--lime); }
.admin-nav-section { font-size:0.68rem; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; color:var(--muted); padding:0.75rem 1rem 0.25rem; }
@media (max-width:900px) { .admin-layout { grid-template-columns:1fr; } .admin-nav { position:static; } }
</style>
@endsection
@section('content')
<div class="container page">
    <div style="margin-bottom:1.5rem;">
        <div class="section-tag">Admin</div>
        <h1 class="syne" style="font-size:1.75rem; font-weight:800;">Admin Panel</h1>
    </div>
    <div class="admin-layout">
        <div class="admin-nav card" style="padding:0.75rem;">
            <div class="admin-nav-section">Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">📊 Dashboard</a>
            <a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}">📈 Reports</a>
            <div class="admin-nav-section">Content</div>
            <a href="{{ route('admin.trainings') }}" class="{{ request()->routeIs('admin.trainings*') ? 'active' : '' }}">🏋️ Trainings</a>
            <a href="{{ route('admin.trainings.create') }}">+ Add Training</a>
            <div class="admin-nav-section">Users</div>
            <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'active' : '' }}">👥 All Users</a>
            <a href="{{ route('admin.sessions') }}" class="{{ request()->routeIs('admin.sessions') ? 'active' : '' }}">📋 Sessions Log</a>
        </div>
        <div>
            @if(session('success'))
                <div class="flash flash-success mb-3">✅ {{ session('success') }}</div>
            @endif
            @yield('admin-content')

            {{-- Default dashboard content --}}
            @if(request()->routeIs('admin.dashboard'))
            <div class="grid-4 mb-4">
                <div class="stat-card">
                    <div class="stat-label">Total Users</div>
                    <div class="stat-value">{{ $stats['total_users'] }}</div>
                    <div class="stat-sub">registered</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Trainings</div>
                    <div class="stat-value">{{ $stats['total_trainings'] }}</div>
                    <div class="stat-sub">in library</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Sessions Today</div>
                    <div class="stat-value">{{ $stats['sessions_today'] }}</div>
                    <div class="stat-sub">workout logs</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Active Today</div>
                    <div class="stat-value">{{ $stats['active_users'] }}</div>
                    <div class="stat-sub">users moved</div>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><span class="syne fw-bold">Recent Sessions</span></div>
                <div style="overflow-x:auto;">
                    <table class="table">
                        <thead><tr><th>User</th><th>Exercise</th><th>Duration</th><th>Calories</th><th>Status</th><th>Time</th></tr></thead>
                        <tbody>
                            @foreach($recentSessions as $s)
                            <tr>
                                <td style="font-size:0.88rem; font-weight:600;">{{ $s->user?->name }}</td>
                                <td style="font-size:0.88rem;">{{ $s->training?->name }}</td>
                                <td style="font-size:0.88rem;">{{ $s->duration_formatted }}</td>
                                <td style="font-size:0.88rem; color:var(--lime);">{{ $s->calories_burned }}</td>
                                <td><span class="badge badge-{{ $s->status === 'completed' ? 'easy' : 'moderate' }}">{{ $s->status }}</span></td>
                                <td class="text-muted" style="font-size:0.8rem;">{{ $s->created_at->diffForHumans() }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
