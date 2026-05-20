@extends('layouts.app')
@section('title', 'Dashboard — FitFlow')
@section('styles')
<style>
.dash-header {
    padding: 2rem 0 1.5rem;
    border-bottom: 1px solid var(--dark4);
    margin-bottom: 2rem;
}
.dash-greeting { font-size: 0.85rem; color: var(--muted); text-transform: uppercase; letter-spacing: 0.08em; font-weight: 600; margin-bottom: 0.25rem; }
.dash-title { font-size: clamp(1.5rem, 3vw, 2rem); font-weight: 800; }
.dash-title span { color: var(--lime); }

/* HOUR TIMELINE */
.hour-timeline {
    background: var(--dark2);
    border: 1px solid var(--dark4);
    border-radius: var(--radius);
    padding: 1.5rem;
    margin-bottom: 1.5rem;
}
.timeline-title {
    font-family: 'Syne', sans-serif;
    font-size: 0.8rem;
    font-weight: 700;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-bottom: 1.25rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.hour-slots {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
    gap: 8px;
}
.hour-slot {
    background: var(--dark3);
    border: 1px solid var(--dark4);
    border-radius: 10px;
    padding: 0.6rem 0.5rem;
    text-align: center;
    cursor: pointer;
    transition: all var(--transition);
    text-decoration: none;
    display: block;
}
.hour-slot:hover { border-color: var(--lime); background: rgba(200,241,53,0.05); }
.hour-slot.done {
    background: rgba(200,241,53,0.1);
    border-color: rgba(200,241,53,0.3);
}
.hour-slot.active {
    background: var(--lime);
    border-color: var(--lime);
    animation: glow 2s infinite;
}
.hour-slot.past { opacity: 0.5; cursor: default; }
.hour-slot .slot-time { font-size: 0.7rem; color: var(--muted); margin-bottom: 0.2rem; font-weight: 600; }
.hour-slot.done .slot-time { color: var(--lime); }
.hour-slot.active .slot-time { color: var(--dark); }
.hour-slot .slot-icon { font-size: 1.1rem; display: block; margin-bottom: 0.1rem; }
.hour-slot .slot-label { font-size: 0.65rem; color: var(--muted); }
.hour-slot.done .slot-label { color: rgba(200,241,53,0.7); }
.hour-slot.active .slot-label, .hour-slot.active .slot-time { color: var(--dark); }

@keyframes glow {
    0%, 100% { box-shadow: 0 0 0 0 rgba(200,241,53,0.5); }
    50% { box-shadow: 0 0 0 8px rgba(200,241,53,0); }
}

/* SUGGESTED */
.suggested-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    margin-top: 1rem;
}
.exercise-card {
    background: var(--dark2);
    border: 1px solid var(--dark4);
    border-radius: var(--radius);
    overflow: hidden;
    transition: border-color var(--transition), transform var(--transition);
    text-decoration: none;
    color: inherit;
    display: block;
}
.exercise-card:hover { border-color: rgba(200,241,53,0.4); transform: translateY(-3px); }
.ex-thumb {
    height: 130px;
    background: var(--dark3);
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
}
.ex-thumb img { width: 100%; height: 100%; object-fit: cover; }
.ex-category-pill {
    position: absolute;
    top: 0.5rem;
    left: 0.5rem;
    font-size: 0.68rem;
    font-weight: 700;
    text-transform: uppercase;
    padding: 0.2rem 0.6rem;
    border-radius: 999px;
    letter-spacing: 0.06em;
}
.ex-body { padding: 1rem; }
.ex-name { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 0.95rem; margin-bottom: 0.35rem; }
.ex-meta { font-size: 0.78rem; color: var(--muted); display: flex; gap: 0.75rem; }

/* RIGHT COLUMN */
.weekly-chart { margin-top: 1rem; }
.week-bars { display: flex; align-items: flex-end; gap: 0.5rem; height: 80px; }
.week-bar-wrap { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 0.35rem; }
.week-bar {
    width: 100%;
    background: rgba(200,241,53,0.15);
    border-radius: 4px 4px 0 0;
    min-height: 4px;
    transition: height 0.5s ease;
    position: relative;
}
.week-bar.today { background: var(--lime); }
.week-bar-label { font-size: 0.68rem; color: var(--muted); font-weight: 600; }

@media (max-width: 900px) {
    .dash-grid { grid-template-columns: 1fr !important; }
    .suggested-grid { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 500px) {
    .suggested-grid { grid-template-columns: 1fr; }
    .hour-slots { grid-template-columns: repeat(3, 1fr); }
}
</style>
@endsection
@section('content')
<div class="container page">
    <div class="dash-header">
        <div class="dash-greeting">👋 Welcome back</div>
        <div class="dash-title"><span>{{ explode(' ', $user->name)[0] }}</span>'s Movement Dashboard</div>
        <p class="text-muted text-sm mt-1">{{ now()->format('l, F j, Y') }} • {{ now()->format('g:i A') }}</p>
    </div>

    <!-- STATS ROW -->
    <div class="grid-4 mb-4">
        <div class="stat-card">
            <div class="stat-label">Today's Sessions</div>
            <div class="stat-value">{{ $todaySessions->where('status','completed')->count() }}</div>
            <div class="stat-sub">of {{ count($workHours) }} work hours</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Calories Burned</div>
            <div class="stat-value">{{ $totalCaloriesToday }}</div>
            <div class="stat-sub">today</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Streak</div>
            <div class="stat-value">{{ $user->streak_days }}🔥</div>
            <div class="stat-sub">days in a row</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Workouts</div>
            <div class="stat-value">{{ $user->total_workouts }}</div>
            <div class="stat-sub">all time</div>
        </div>
    </div>

    <div style="display:grid; grid-template-columns: 1fr 320px; gap: 1.5rem;" class="dash-grid">
        <div>
            <!-- HOUR TIMELINE -->
            <div class="hour-timeline">
                <div class="timeline-title">
                    <span>⏰ Today's Movement Timeline</span>
                    <span style="color: var(--lime);">{{ count($completedHours) }}/{{ count($workHours) }} done</span>
                </div>
                <div class="hour-slots">
                    @foreach($workHours as $hour)
                        @php
                            $isPast = $hour < $currentHour;
                            $isActive = $hour === $currentHour;
                            $isDone = in_array($hour, $completedHours);
                            $label12 = $hour >= 12 ? ($hour === 12 ? '12PM' : ($hour-12).'PM') : ($hour === 0 ? '12AM' : $hour.'AM');
                            $session = $todaySessions->firstWhere('hour_slot', $hour);
                        @endphp
                        @if($isDone)
                            <div class="hour-slot done" title="{{ $session?->training?->name ?? 'Completed' }}">
                                <div class="slot-time">{{ $label12 }}</div>
                                <span class="slot-icon">✅</span>
                                <div class="slot-label">{{ $session?->training?->category ?? 'done' }}</div>
                            </div>
                        @elseif($isActive)
                            <a href="{{ route('trainings.index') }}" class="hour-slot active">
                                <div class="slot-time">{{ $label12 }}</div>
                                <span class="slot-icon">⚡</span>
                                <div class="slot-label">Move now!</div>
                            </a>
                        @elseif($isPast)
                            <div class="hour-slot past">
                                <div class="slot-time">{{ $label12 }}</div>
                                <span class="slot-icon">—</span>
                                <div class="slot-label">missed</div>
                            </div>
                        @else
                            <a href="{{ route('trainings.index') }}" class="hour-slot">
                                <div class="slot-time">{{ $label12 }}</div>
                                <span class="slot-icon">○</span>
                                <div class="slot-label">upcoming</div>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>

            <!-- SUGGESTED TRAININGS -->
            <div class="card">
                <div class="card-header flex justify-between items-center">
                    <span class="syne fw-bold">💡 Quick Picks for This Hour</span>
                    <a href="{{ route('trainings.index') }}" class="btn btn-secondary btn-sm">View All</a>
                </div>
                <div style="padding: 1.25rem;">
                    <div class="suggested-grid">
                        @foreach($suggestedTrainings as $t)
                        <a href="{{ route('workout.start', $t) }}" class="exercise-card">
                            <div class="ex-thumb">
                                @if($t->thumbnail)
                                    <img src="{{ $t->thumbnail }}" alt="{{ $t->name }}" loading="lazy">
                                @else
                                    {{ $t->category_icon }}
                                @endif
                                <span class="ex-category-pill badge badge-{{ $t->category }}">{{ $t->category }}</span>
                            </div>
                            <div class="ex-body">
                                <div class="ex-name">{{ $t->name }}</div>
                                <div class="ex-meta">
                                    <span>⏱ {{ $t->duration_formatted }}</span>
                                    <span>🔥 {{ $t->calories_per_minute }} cal/min</span>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN -->
        <div>
            <!-- WEEKLY CHART -->
            <div class="card mb-3">
                <div class="card-header">
                    <span class="syne fw-bold">📈 This Week</span>
                </div>
                <div style="padding: 1.25rem;">
                    <div class="week-bars">
                        @php $maxWeek = max(array_column($weeklyStats, 'count'), 1); @endphp
                        @foreach($weeklyStats as $i => $day)
                            <div class="week-bar-wrap">
                                <div class="week-bar {{ $i === 6 ? 'today' : '' }}"
                                    style="height: {{ max(8, ($day['count'] / $maxWeek) * 80) }}px;"
                                    title="{{ $day['count'] }} sessions"></div>
                                <div class="week-bar-label">{{ $day['date'] }}</div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-2 text-sm text-muted">{{ collect($weeklyStats)->sum('count') }} sessions this week</div>
                </div>
            </div>

            <!-- PROFILE CARD -->
            <div class="card mb-3">
                <div class="card-body">
                    <div class="flex items-center gap-2 mb-3">
                        <div style="width:44px;height:44px;border-radius:50%;background:rgba(200,241,53,0.15);display:flex;align-items:center;justify-content:center;font-size:1.25rem;flex-shrink:0;">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <div>
                            <div class="fw-bold" style="font-size:0.95rem;">{{ $user->name }}</div>
                            <div class="text-muted text-sm">{{ $user->job_title ?: 'No title set' }}</div>
                        </div>
                    </div>
                    @if($user->bmi)
                    <div style="display:flex; gap:0.75rem; margin-bottom:1rem;">
                        <div style="flex:1; text-align:center; background:var(--dark3); border-radius:8px; padding:0.6rem;">
                            <div style="font-size:1.1rem; font-weight:700; color:var(--lime);">{{ $user->bmi }}</div>
                            <div style="font-size:0.68rem; color:var(--muted); text-transform:uppercase; letter-spacing:0.05em;">BMI</div>
                        </div>
                        <div style="flex:1; text-align:center; background:var(--dark3); border-radius:8px; padding:0.6rem;">
                            <div style="font-size:1.1rem; font-weight:700; color:var(--lime);">{{ ucfirst($user->fitness_level) }}</div>
                            <div style="font-size:0.68rem; color:var(--muted); text-transform:uppercase; letter-spacing:0.05em;">Level</div>
                        </div>
                    </div>
                    @endif
                    <a href="{{ route('profile.show') }}" class="btn btn-secondary btn-sm w-full" style="justify-content:center;">Edit Profile</a>
                </div>
            </div>

            <!-- TODAY SESSIONS -->
            @if($todaySessions->count() > 0)
            <div class="card">
                <div class="card-header">
                    <span class="syne fw-bold">Today's Log</span>
                </div>
                <div style="padding: 0.5rem 1rem;">
                    @foreach($todaySessions as $s)
                    <div style="padding:0.6rem 0; border-bottom:1px solid rgba(255,255,255,0.04); display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <div style="font-size:0.88rem; font-weight:600;">{{ $s->training?->name }}</div>
                            <div class="text-muted text-sm">{{ $s->duration_formatted }} • {{ $s->calories_burned }} cal</div>
                        </div>
                        <span class="badge badge-{{ $s->status === 'completed' ? 'easy' : 'moderate' }}">{{ $s->status }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
