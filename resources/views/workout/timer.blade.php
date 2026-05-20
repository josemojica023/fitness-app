@extends('layouts.app')
@section('title', 'Workout Timer — ' . $training->name)
@section('styles')
<style>
.timer-wrap {
    min-height: calc(100vh - 64px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem 1.5rem;
    background: radial-gradient(ellipse 80% 60% at 50% 20%, rgba(200,241,53,0.06) 0%, transparent 60%);
}
.timer-card {
    background: var(--dark2);
    border: 1px solid var(--dark4);
    border-radius: 24px;
    width: 100%;
    max-width: 500px;
    overflow: hidden;
}
.timer-thumb {
    height: 200px;
    background: var(--dark3);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 6rem;
    position: relative;
    overflow: hidden;
}
.timer-thumb img { width:100%; height:100%; object-fit:cover; }
.timer-thumb::after {
    content:'';
    position:absolute;
    bottom:0; left:0; right:0;
    height:80px;
    background: linear-gradient(to top, var(--dark2), transparent);
}
.timer-info { padding: 1.5rem 1.5rem 0.75rem; }
.timer-meta { display:flex; gap:0.5rem; flex-wrap:wrap; margin-bottom:0.75rem; }
.timer-name { font-family:'Syne',sans-serif; font-size:1.4rem; font-weight:800; margin-bottom:0.25rem; }
.timer-desc { font-size:0.88rem; color:var(--text2); line-height:1.5; }

.timer-main { padding: 1.5rem; text-align: center; }
.timer-circle {
    width: 200px;
    height: 200px;
    margin: 0 auto 1.5rem;
    position: relative;
}
.timer-svg { width:100%; height:100%; transform:rotate(-90deg); }
.timer-track { fill:none; stroke:var(--dark3); stroke-width:8; }
.timer-progress { fill:none; stroke:var(--lime); stroke-width:8; stroke-linecap:round; transition:stroke-dashoffset 1s linear; }
.timer-progress.paused { stroke: var(--orange); }
.timer-progress.done { stroke: var(--green); }
.timer-display {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}
.timer-time { font-family:'Syne',sans-serif; font-size:2.75rem; font-weight:800; line-height:1; }
.timer-status { font-size:0.72rem; text-transform:uppercase; letter-spacing:0.1em; color:var(--muted); margin-top:0.2rem; font-weight:600; }

.timer-controls { display:flex; gap:0.75rem; justify-content:center; margin-bottom:1.5rem; flex-wrap:wrap; }
.timer-btn {
    width:64px; height:64px;
    border-radius:50%;
    display:flex; align-items:center; justify-content:center;
    font-size:1.5rem;
    border:none; cursor:pointer;
    transition:all var(--transition);
}
.btn-start { background: var(--lime); color: var(--dark); }
.btn-start:hover { background: var(--lime-dark); transform: scale(1.05); }
.btn-pause { background: rgba(245,158,11,0.15); color: var(--orange); border: 1px solid rgba(245,158,11,0.3); }
.btn-pause:hover { background: rgba(245,158,11,0.25); transform: scale(1.05); }
.btn-stop { background: rgba(255,68,68,0.1); color: var(--red); border: 1px solid rgba(255,68,68,0.2); }
.btn-stop:hover { background: rgba(255,68,68,0.2); transform: scale(1.05); }

.timer-stats { display:grid; grid-template-columns:1fr 1fr; gap:0.75rem; margin-bottom:1.25rem; }
.t-stat { background:var(--dark3); border-radius:var(--radius-sm); padding:0.75rem; text-align:center; }
.t-stat-val { font-family:'Syne',sans-serif; font-size:1.25rem; font-weight:700; color:var(--lime); }
.t-stat-label { font-size:0.7rem; text-transform:uppercase; letter-spacing:0.05em; color:var(--muted); }

/* MODAL */
.modal-overlay {
    position:fixed; inset:0; background:rgba(0,0,0,0.7); z-index:200;
    display:flex; align-items:center; justify-content:center;
    padding:1.5rem; opacity:0; pointer-events:none;
    transition: opacity 0.3s;
}
.modal-overlay.open { opacity:1; pointer-events:all; }
.modal-box { background:var(--dark2); border:1px solid var(--dark4); border-radius:var(--radius); padding:2rem; max-width:400px; width:100%; text-align:center; }
.modal-icon { font-size:3rem; margin-bottom:1rem; }
.modal-title { font-family:'Syne',sans-serif; font-size:1.4rem; font-weight:800; margin-bottom:0.5rem; }
.modal-desc { color:var(--text2); font-size:0.9rem; line-height:1.6; margin-bottom:1.5rem; }
.star-rating { display:flex; gap:0.5rem; justify-content:center; margin-bottom:1rem; font-size:1.75rem; cursor:pointer; }
.star-rating .star { transition:transform 0.15s; }
.star-rating .star:hover, .star-rating .star.active { transform:scale(1.2); }

@media (max-width:480px) {
    .timer-circle { width:170px; height:170px; }
    .timer-time { font-size:2.2rem; }
}
</style>
@endsection
@section('content')
<div class="timer-wrap">
    <div class="timer-card">
        <div class="timer-thumb">
            @if($training->thumbnail)
                <img src="{{ $training->thumbnail }}" alt="{{ $training->name }}">
            @else
                {{ $training->category_icon }}
            @endif
        </div>
        <div class="timer-info">
            <div class="timer-meta">
                <span class="badge badge-{{ $training->category }}">{{ ucfirst($training->category) }}</span>
                <span class="badge badge-{{ $training->difficulty }}">{{ ucfirst($training->difficulty) }}</span>
            </div>
            <div class="timer-name">{{ $training->name }}</div>
            <div class="timer-desc">{{ Str::limit($training->description, 120) }}</div>
        </div>
        <div class="timer-main">
            <div class="timer-circle">
                <svg class="timer-svg" viewBox="0 0 100 100">
                    <circle class="timer-track" cx="50" cy="50" r="44"/>
                    <circle class="timer-progress" id="timerProgress" cx="50" cy="50" r="44"
                        stroke-dasharray="{{ 2 * pi() * 44 }}"
                        stroke-dashoffset="0"/>
                </svg>
                <div class="timer-display">
                    <div class="timer-time" id="timerDisplay">{{ gmdate('i:s', $training->duration_seconds) }}</div>
                    <div class="timer-status" id="timerStatus">Ready</div>
                </div>
            </div>

            <div class="timer-stats">
                <div class="t-stat">
                    <div class="t-stat-val" id="elapsedDisplay">0:00</div>
                    <div class="t-stat-label">Elapsed</div>
                </div>
                <div class="t-stat">
                    <div class="t-stat-val" id="caloriesDisplay">0</div>
                    <div class="t-stat-label">Calories</div>
                </div>
            </div>

            <div class="timer-controls">
                <button class="timer-btn btn-stop" id="stopBtn" onclick="stopTimer()" title="Stop">■</button>
                <button class="timer-btn btn-start" id="mainBtn" onclick="toggleTimer()" title="Start">▶</button>
                <a href="{{ route('trainings.show', $training) }}" class="timer-btn btn-stop" title="Back" style="text-decoration:none; font-size:1rem; color:var(--muted);">✕</a>
            </div>

            <p class="text-muted text-sm">Press Start to begin. Pause anytime. Stop to save your session.</p>
        </div>
    </div>
</div>

<!-- COMPLETION MODAL -->
<div class="modal-overlay" id="completeModal">
    <div class="modal-box">
        <div class="modal-icon" id="modalIcon">🎉</div>
        <div class="modal-title" id="modalTitle">Great Work!</div>
        <div class="modal-desc" id="modalDesc">You completed the session!</div>
        <div class="star-rating" id="starRating">
            <span class="star" data-val="1">⭐</span>
            <span class="star" data-val="2">⭐</span>
            <span class="star" data-val="3">⭐</span>
            <span class="star" data-val="4">⭐</span>
            <span class="star" data-val="5">⭐</span>
        </div>
        <p class="text-muted text-sm" style="margin-bottom:1rem;">Rate this exercise (optional)</p>
        <div style="display:flex; gap:0.75rem; justify-content:center;">
            <button onclick="saveSession()" class="btn btn-primary">Save & Continue</button>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</div>

<script>
const TOTAL = {{ $training->duration_seconds }};
const TRAINING_ID = {{ $training->id }};
const CAL_PER_MIN = {{ $training->calories_per_minute }};
const CIRCUMFERENCE = 2 * Math.PI * 44;

let elapsed = 0;
let running = false;
let interval = null;
let sessionStatus = 'completed';
let rating = null;

const progressEl = document.getElementById('timerProgress');
const displayEl = document.getElementById('timerDisplay');
const statusEl = document.getElementById('timerStatus');
const mainBtn = document.getElementById('mainBtn');
const elapsedEl = document.getElementById('elapsedDisplay');
const calEl = document.getElementById('caloriesDisplay');

function formatTime(s) {
    const m = Math.floor(s / 60);
    const sec = s % 60;
    return m + ':' + String(sec).padStart(2, '0');
}

function updateDisplay() {
    const remaining = TOTAL - elapsed;
    displayEl.textContent = formatTime(remaining);
    elapsedEl.textContent = formatTime(elapsed);

    const cal = Math.round((elapsed / 60) * CAL_PER_MIN);
    calEl.textContent = cal;

    const ratio = elapsed / TOTAL;
    const offset = CIRCUMFERENCE * (1 - ratio);
    progressEl.style.strokeDashoffset = offset;
}

function toggleTimer() {
    if (!running) startTimer();
    else pauseTimer();
}

function startTimer() {
    running = true;
    mainBtn.textContent = '⏸';
    mainBtn.classList.remove('btn-start');
    mainBtn.classList.add('btn-pause');
    statusEl.textContent = 'Active';
    progressEl.classList.remove('paused');

    interval = setInterval(() => {
        elapsed++;
        updateDisplay();
        if (elapsed >= TOTAL) {
            clearInterval(interval);
            running = false;
            sessionStatus = 'completed';
            openModal(true);
        }
    }, 1000);
}

function pauseTimer() {
    running = false;
    clearInterval(interval);
    mainBtn.textContent = '▶';
    mainBtn.classList.add('btn-start');
    mainBtn.classList.remove('btn-pause');
    statusEl.textContent = 'Paused';
    progressEl.classList.add('paused');
}

function stopTimer() {
    if (elapsed === 0) {
        window.location.href = '{{ route("trainings.show", $training) }}';
        return;
    }
    clearInterval(interval);
    running = false;
    sessionStatus = elapsed >= TOTAL ? 'completed' : 'partial';
    openModal(sessionStatus === 'completed');
}

function openModal(completed) {
    const modal = document.getElementById('completeModal');
    const icon = document.getElementById('modalIcon');
    const title = document.getElementById('modalTitle');
    const desc = document.getElementById('modalDesc');
    const cal = Math.round((elapsed / 60) * CAL_PER_MIN);

    if (completed) {
        icon.textContent = '🎉';
        title.textContent = 'Workout Complete!';
        desc.textContent = `Amazing! You finished all ${formatTime(TOTAL)} and burned ~${cal} calories. How do you feel?`;
    } else {
        icon.textContent = '💪';
        title.textContent = 'Session Recorded';
        desc.textContent = `You moved for ${formatTime(elapsed)} and burned ~${cal} calories. Partial sessions count!`;
    }
    modal.classList.add('open');

    // Star rating
    document.querySelectorAll('.star').forEach(star => {
        star.addEventListener('click', () => {
            rating = parseInt(star.dataset.val);
            document.querySelectorAll('.star').forEach((s, i) => {
                s.classList.toggle('active', i < rating);
            });
        });
    });
}

function saveSession() {
    const btn = document.querySelector('#completeModal .btn-primary');
    btn.textContent = 'Saving...';
    btn.disabled = true;

    fetch('{{ route("workout.record") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({
            training_id: TRAINING_ID,
            duration_seconds: elapsed,
            status: sessionStatus,
            rating: rating,
        })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            window.location.href = '{{ route("dashboard") }}';
        }
    })
    .catch(() => {
        btn.textContent = 'Save & Continue';
        btn.disabled = false;
    });
}

// Initial display
updateDisplay();
</script>
@endsection
