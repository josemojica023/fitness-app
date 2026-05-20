{{-- admin/users.blade.php --}}
@extends('layouts.app')
@section('title', 'Users — Admin')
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
            <a href="{{ route('admin.users') }}" class="active">👥 All Users</a>
            <a href="{{ route('admin.sessions') }}">📋 Sessions Log</a>
        </div>
        <div>
            <h1 class="syne mb-4" style="font-size:1.5rem; font-weight:800;">All Users ({{ $users->total() }})</h1>
            <div class="card">
                <div style="overflow-x:auto;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Company</th>
                                <th>Fitness Level</th>
                                <th>Notifications</th>
                                <th>Sessions</th>
                                <th>Joined</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $u)
                            <tr>
                                <td>
                                    <div>
                                        <div style="font-weight:600; font-size:0.9rem;">{{ $u->name }}</div>
                                        <div class="text-muted" style="font-size:0.75rem;">{{ $u->email }}</div>
                                        @if($u->job_title)<div style="font-size:0.75rem; color:var(--lime);">{{ $u->job_title }}</div>@endif
                                    </div>
                                </td>
                                <td style="font-size:0.88rem;">{{ $u->company ?: '—' }}</td>
                                <td><span class="badge badge-{{ $u->fitness_level === 'beginner' ? 'easy' : ($u->fitness_level === 'intermediate' ? 'moderate' : 'hard') }}">{{ ucfirst($u->fitness_level) }}</span></td>
                                <td style="font-size:1rem;">{{ $u->hourly_notifications ? '🔔' : '🔕' }}</td>
                                <td style="color:var(--lime); font-weight:600;">{{ $u->workout_sessions_count }}</td>
                                <td class="text-muted" style="font-size:0.8rem;">{{ $u->created_at->format('M j, Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div style="padding:1rem 1.5rem;">{{ $users->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
