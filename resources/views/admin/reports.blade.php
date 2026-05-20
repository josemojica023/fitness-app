@extends('layouts.app')
@section('title', 'Reports — Admin')
@section('styles')
<style>
.admin-layout { display:grid; grid-template-columns:220px 1fr; gap:2rem; align-items:start; }
.admin-nav a { display:block; padding:0.6rem 1rem; border-radius:var(--radius-sm); text-decoration:none; color:var(--text2); font-size:0.88rem; font-weight:500; transition:all var(--transition); margin-bottom:0.2rem; }
.admin-nav a:hover { background:var(--dark3); color:var(--lime); }
.admin-nav a.active { background:rgba(200,241,53,0.1); color:var(--lime); }
.admin-nav-section { font-size:0.68rem; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; color:var(--muted); padding:0.75rem 1rem 0.25rem; }
.bar-chart { display:flex; flex-direction:column; gap:0.6rem; }
.bar-row { display:flex; align-items:center; gap:0.75rem; }
.bar-name { width:160px; font-size:0.82rem; text-align:right; color:var(--text2); flex-shrink:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.bar-track { flex:1; background:var(--dark3); border-radius:4px; height:20px; overflow:hidden; }
.bar-fill { height:100%; background:rgba(200,241,53,0.4); border-radius:4px; display:flex; align-items:center; padding-left:0.4rem; font-size:0.72rem; font-weight:700; color:var(--lime); transition:width 0.6s ease; }
@media (max-width:900px) { .admin-layout { grid-template-columns:1fr; } }
</style>
@endsection
@section('content')
<div class="container page">
    <div class="admin-layout">
        <div class="admin-nav card" style="padding:0.75rem;">
            <div class="admin-nav-section">Overview</div>
            <a href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
            <a href="{{ route('admin.reports') }}" class="active">📈 Reports</a>
            <div class="admin-nav-section">Content</div>
            <a href="{{ route('admin.trainings') }}">🏋️ Trainings</a>
            <a href="{{ route('admin.trainings.create') }}">+ Add Training</a>
            <div class="admin-nav-section">Users</div>
            <a href="{{ route('admin.users') }}">👥 All Users</a>
            <a href="{{ route('admin.sessions') }}">📋 Sessions Log</a>
        </div>
        <div>
            <h1 class="syne mb-4" style="font-size:1.5rem; font-weight:800;">Reports & Analytics</h1>

            <div class="grid-2 mb-4">
                <div class="card">
                    <div class="card-header"><span class="syne fw-bold">🏆 Most Popular Exercises</span></div>
                    <div class="card-body">
                        @php $maxCount = $topTrainings->max('completed_count') ?: 1; @endphp
                        <div class="bar-chart">
                            @foreach($topTrainings as $t)
                            <div class="bar-row">
                                <div class="bar-name" title="{{ $t->name }}">{{ $t->name }}</div>
                                <div class="bar-track">
                                    <div class="bar-fill" style="width:{{ max(8, ($t->completed_count / $maxCount) * 100) }}%">{{ $t->completed_count }}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><span class="syne fw-bold">📅 Daily Activity (Last 30 Days)</span></div>
                    <div class="card-body">
                        @php $maxDay = $dailyActivity->max('count') ?: 1; @endphp
                        <div style="display:flex; align-items:flex-end; gap:4px; height:120px; margin-bottom:0.5rem;">
                            @foreach($dailyActivity->take(30)->reverse() as $day)
                            <div style="flex:1; display:flex; flex-direction:column; align-items:center; gap:3px; height:100%;">
                                <div style="flex:1; display:flex; align-items:flex-end; width:100%;">
                                    <div style="width:100%; height:{{ max(4, ($day->count / $maxDay) * 100) }}%; background:rgba(200,241,53,0.25); border-radius:3px 3px 0 0;" title="{{ $day->session_date }}: {{ $day->count }} sessions"></div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="text-muted text-sm">{{ $dailyActivity->sum('count') }} total sessions • {{ $dailyActivity->sum('total_calories') }} total cal</div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><span class="syne fw-bold">Daily Breakdown</span></div>
                <div style="overflow-x:auto;">
                    <table class="table">
                        <thead><tr><th>Date</th><th>Sessions</th><th>Total Calories</th><th>Activity</th></tr></thead>
                        <tbody>
                            @foreach($dailyActivity as $day)
                            <tr>
                                <td style="font-size:0.88rem;">{{ \Carbon\Carbon::parse($day->session_date)->format('M j, Y') }}</td>
                                <td style="color:var(--lime); font-weight:600;">{{ $day->count }}</td>
                                <td style="font-size:0.88rem;">{{ number_format($day->total_calories) }}</td>
                                <td>
                                    <div style="width:{{ min(150, $day->count * 10) }}px; height:6px; background:rgba(200,241,53,0.3); border-radius:3px; overflow:hidden;">
                                        <div style="width:100%; height:100%; background:var(--lime);"></div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
