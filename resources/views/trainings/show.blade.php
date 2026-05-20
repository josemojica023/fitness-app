@extends('layouts.app')
@section('title', $training->name . ' — FitFlow')
@section('styles')
<style>
.training-detail { padding: 2rem 0 4rem; }
.detail-grid { display: grid; grid-template-columns: 1fr 380px; gap: 2rem; align-items: start; }
.detail-hero {
    border-radius: var(--radius);
    overflow: hidden;
    position: relative;
    background: var(--dark3);
    aspect-ratio: 16/9;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 5rem;
    margin-bottom: 1.5rem;
}
.detail-hero img { width:100%; height:100%; object-fit:cover; }
.video-container { position:relative; padding-bottom:56.25%; height:0; overflow:hidden; border-radius:var(--radius); margin-bottom:1.5rem; }
.video-container iframe { position:absolute; top:0; left:0; width:100%; height:100%; border:none; }
.detail-meta { display:flex; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem; }
.meta-item { background:var(--dark3); border-radius:var(--radius-sm); padding:0.6rem 1rem; }
.meta-label { font-size:0.68rem; text-transform:uppercase; letter-spacing:0.06em; color:var(--muted); font-weight:600; }
.meta-value { font-size:1rem; font-weight:700; font-family:'Syne',sans-serif; color:var(--lime); }
.instructions-list { list-style:none; counter-reset:steps; }
.instructions-list li { counter-increment:steps; display:flex; gap:0.75rem; margin-bottom:0.75rem; align-items:flex-start; }
.instructions-list li::before {
    content: counter(steps);
    min-width:24px; height:24px; border-radius:50%;
    background:rgba(200,241,53,0.15); color:var(--lime);
    display:flex; align-items:center; justify-content:center;
    font-size:0.72rem; font-weight:800; font-family:'Syne',sans-serif;
    flex-shrink:0; margin-top:0.1rem;
}
.related-item { display:flex; gap:0.75rem; align-items:center; padding:0.6rem 0; border-bottom:1px solid rgba(255,255,255,0.04); text-decoration:none; color:inherit; transition: opacity var(--transition); }
.related-item:hover { opacity: 0.8; }
.related-thumb { width:56px; height:56px; border-radius:8px; background:var(--dark3); display:flex; align-items:center; justify-content:center; font-size:1.5rem; flex-shrink:0; overflow:hidden; }
.related-thumb img { width:100%; height:100%; object-fit:cover; }
@media (max-width:900px) { .detail-grid { grid-template-columns:1fr; } }
</style>
@endsection
@section('content')
<div class="container training-detail">
    <div class="mb-3">
        <a href="{{ route('trainings.index') }}" class="btn btn-secondary btn-sm">← Back to Library</a>
    </div>

    <div class="detail-grid">
        <div>
            @if($training->video_url)
                @php
                    preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\n]+)/', $training->video_url, $ytMatch);
                    $ytId = $ytMatch[1] ?? null;
                @endphp
                @if($ytId)
                <div class="video-container">
                    <iframe src="https://www.youtube.com/embed/{{ $ytId }}" allowfullscreen loading="lazy"></iframe>
                </div>
                @else
                    <div class="detail-hero">
                        @if($training->thumbnail)<img src="{{ $training->thumbnail }}" alt="{{ $training->name }}">@else{{ $training->category_icon }}@endif
                    </div>
                @endif
            @else
                <div class="detail-hero">
                    @if($training->thumbnail)<img src="{{ $training->thumbnail }}" alt="{{ $training->name }}">@else{{ $training->category_icon }}@endif
                </div>
            @endif

            <div style="display:flex; gap:0.5rem; flex-wrap:wrap; margin-bottom:1rem;">
                <span class="badge badge-{{ $training->category }}">{{ ucfirst($training->category) }}</span>
                <span class="badge badge-{{ $training->difficulty }}">{{ ucfirst($training->difficulty) }}</span>
                @if($training->requires_equipment)
                    <span class="badge" style="background:rgba(139,92,246,0.15); color:#c4b5fd;">Equipment Needed</span>
                @endif
            </div>

            <h1 class="syne" style="font-size:1.75rem; font-weight:800; margin-bottom:0.75rem;">{{ $training->name }}</h1>
            <p style="color:var(--text2); line-height:1.7; margin-bottom:1.5rem;">{{ $training->description }}</p>

            <div class="detail-meta">
                <div class="meta-item">
                    <div class="meta-label">Duration</div>
                    <div class="meta-value">{{ $training->duration_formatted }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Cal/min</div>
                    <div class="meta-value">{{ $training->calories_per_minute }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Est. Calories</div>
                    <div class="meta-value">~{{ round($training->calories_per_minute * $training->duration_seconds / 60) }}</div>
                </div>
            </div>

            @if($training->instructions)
            <div class="card mb-3">
                <div class="card-header"><span class="syne fw-bold">📋 Instructions</span></div>
                <div class="card-body">
                    <ol class="instructions-list">
                        @foreach(explode("\n", trim($training->instructions)) as $step)
                            @if(trim($step))
                            <li><span>{{ trim($step) }}</span></li>
                            @endif
                        @endforeach
                    </ol>
                </div>
            </div>
            @endif

            @if($training->requires_equipment && $training->equipment_needed)
            <div class="card" style="border-color:rgba(139,92,246,0.3);">
                <div class="card-body">
                    <strong>🎒 Equipment needed:</strong> <span class="text-muted">{{ $training->equipment_needed }}</span>
                </div>
            </div>
            @endif
        </div>

        <!-- SIDEBAR -->
        <div>
            <div class="card mb-3" style="position:sticky; top:80px;">
                <div class="card-body" style="text-align:center;">
                    @auth
                    <a href="{{ route('workout.start', $training) }}" class="btn btn-primary btn-lg w-full" style="justify-content:center; margin-bottom:0.75rem;">
                        ▶ Start This Exercise
                    </a>
                    <p class="text-muted text-sm">This will open the workout timer and record your session.</p>
                    @else
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg w-full" style="justify-content:center; margin-bottom:0.75rem;">
                        Sign Up to Start →
                    </a>
                    <p class="text-muted text-sm">Create a free account to track your movement sessions.</p>
                    @endauth
                </div>
            </div>

            @if($related->count() > 0)
            <div class="card">
                <div class="card-header"><span class="syne fw-bold">Similar Exercises</span></div>
                <div style="padding: 0.5rem 1rem 1rem;">
                    @foreach($related as $r)
                    <a href="{{ route('trainings.show', $r) }}" class="related-item">
                        <div class="related-thumb">
                            @if($r->thumbnail)<img src="{{ $r->thumbnail }}" alt="{{ $r->name }}">@else{{ $r->category_icon }}@endif
                        </div>
                        <div>
                            <div style="font-weight:600; font-size:0.9rem;">{{ $r->name }}</div>
                            <div class="text-muted text-sm">{{ $r->duration_formatted }} • {{ ucfirst($r->difficulty) }}</div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
