@extends('layouts.app')
@section('title', 'My History — FitFlow')
@section('content')
<div class="container page">
    <div class="mb-4 flex justify-between items-center" style="flex-wrap:wrap; gap:1rem;">
        <div>
            <div class="section-tag">Activity</div>
            <h1 class="syne" style="font-size:1.75rem; font-weight:800;">My Workout History</h1>
        </div>
        <a href="{{ route('trainings.index') }}" class="btn btn-primary">+ New Workout</a>
    </div>

    <div class="grid-4 mb-4">
        <div class="stat-card">
            <div class="stat-label">Total Sessions</div>
            <div class="stat-value">{{ $stats['total_sessions'] }}</div>
            <div class="stat-sub">completed</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Calories Burned</div>
            <div class="stat-value">{{ number_format($stats['total_calories']) }}</div>
            <div class="stat-sub">all time</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Time</div>
            <div class="stat-value">{{ $stats['total_minutes'] }}m</div>
            <div class="stat-sub">of active movement</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Current Streak</div>
            <div class="stat-value">{{ $stats['streak_days'] }}🔥</div>
            <div class="stat-sub">days in a row</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header flex justify-between items-center">
            <span class="syne fw-bold">Session Log</span>
            <span class="text-muted text-sm">{{ $stats['this_week'] }} sessions this week</span>
        </div>
        @if($sessions->count() > 0)
        <div style="overflow-x:auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Exercise</th>
                        <th>Date</th>
                        <th>Hour Slot</th>
                        <th>Duration</th>
                        <th>Calories</th>
                        <th>Status</th>
                        <th>Rating</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sessions as $s)
                    <tr>
                        <td>
                            <div style="display:flex; align-items:center; gap:0.6rem;">
                                <span style="font-size:1.25rem;">{{ $s->training?->category_icon }}</span>
                                <div>
                                    <div style="font-weight:600; font-size:0.9rem;">{{ $s->training?->name ?? 'Deleted' }}</div>
                                    <div class="text-muted" style="font-size:0.75rem;">{{ ucfirst($s->training?->category ?? '') }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:0.88rem;">{{ $s->session_date->format('M j, Y') }}</td>
                        <td style="font-size:0.88rem;">
                            @php
                                $h = $s->hour_slot;
                                $label = $h >= 12 ? (($h === 12) ? '12PM' : ($h-12).'PM') : ($h === 0 ? '12AM' : $h.'AM');
                            @endphp
                            {{ $label }}
                        </td>
                        <td style="font-size:0.88rem;">{{ $s->duration_formatted }}</td>
                        <td style="font-size:0.88rem; color:var(--lime); font-weight:600;">{{ $s->calories_burned }}</td>
                        <td>
                            <span class="badge badge-{{ $s->status === 'completed' ? 'easy' : ($s->status === 'partial' ? 'moderate' : 'hard') }}">
                                {{ ucfirst($s->status) }}
                            </span>
                        </td>
                        <td>
                            @if($s->rating)
                                <span>{{ str_repeat('⭐', $s->rating) }}</span>
                            @else
                                <span class="text-muted text-sm">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="padding:1rem 1.5rem;">{{ $sessions->links() }}</div>
        @else
        <div style="text-align:center; padding:3rem; color:var(--muted);">
            <div style="font-size:2.5rem; margin-bottom:1rem;">📭</div>
            <p>No workout sessions yet.</p>
            <a href="{{ route('trainings.index') }}" class="btn btn-primary mt-2">Start Your First Workout</a>
        </div>
        @endif
    </div>
</div>
@endsection
