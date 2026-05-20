@extends('layouts.app')
@section('title', 'FitFlow — Move Every Hour')
@section('styles')
<style>
.hero {
    min-height: calc(100vh - 64px);
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
    padding: 4rem 1.5rem;
}
.hero-bg {
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 80% 60% at 60% 40%, rgba(200,241,53,0.07) 0%, transparent 70%),
                radial-gradient(ellipse 50% 50% at 10% 80%, rgba(200,241,53,0.04) 0%, transparent 60%);
    pointer-events: none;
}
.hero-grid {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: center;
    width: 100%;
}
.hero-tag {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(200,241,53,0.1);
    border: 1px solid rgba(200,241,53,0.25);
    border-radius: 999px;
    padding: 0.35rem 1rem;
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--lime);
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-bottom: 1.5rem;
}
.hero h1 {
    font-size: clamp(2.5rem, 5vw, 4rem);
    font-weight: 800;
    line-height: 1.05;
    margin-bottom: 1.5rem;
}
.hero h1 span { color: var(--lime); }
.hero-desc {
    font-size: 1.1rem;
    color: var(--text2);
    line-height: 1.7;
    margin-bottom: 2rem;
    max-width: 480px;
}
.hero-cta { display: flex; gap: 1rem; flex-wrap: wrap; }
.hero-visual {
    position: relative;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}
.hour-tracker {
    background: var(--dark2);
    border: 1px solid var(--dark4);
    border-radius: var(--radius);
    padding: 1.5rem;
}
.hour-tracker-title {
    font-family: 'Syne', sans-serif;
    font-size: 0.85rem;
    font-weight: 700;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-bottom: 1rem;
}
.hour-grid {
    display: grid;
    grid-template-columns: repeat(9, 1fr);
    gap: 6px;
}
.hour-dot {
    aspect-ratio: 1;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.55rem;
    font-weight: 700;
    background: var(--dark3);
    color: var(--muted);
    transition: all 0.3s;
}
.hour-dot.done { background: rgba(200,241,53,0.15); color: var(--lime); }
.hour-dot.active { background: var(--lime); color: var(--dark); animation: pulse 2s infinite; }
.hour-dot.missed { background: rgba(255,68,68,0.1); color: rgba(255,68,68,0.5); }

.mini-card {
    background: var(--dark2);
    border: 1px solid var(--dark4);
    border-radius: var(--radius);
    padding: 1.25rem;
    display: flex;
    align-items: center;
    gap: 1rem;
}
.mini-card-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    background: rgba(200,241,53,0.1);
    flex-shrink: 0;
}
.mini-card-text { font-size: 0.85rem; color: var(--text2); }
.mini-card-val { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1.25rem; }

@keyframes pulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(200,241,53,0.4); }
    50% { box-shadow: 0 0 0 8px rgba(200,241,53,0); }
}

.features {
    padding: 5rem 0;
    border-top: 1px solid var(--dark4);
}
.features-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
    margin-top: 3rem;
}
.feature-card {
    background: var(--dark2);
    border: 1px solid var(--dark4);
    border-radius: var(--radius);
    padding: 2rem;
    transition: border-color var(--transition), transform var(--transition);
}
.feature-card:hover { border-color: rgba(200,241,53,0.3); transform: translateY(-4px); }
.feature-icon { font-size: 2rem; margin-bottom: 1rem; }
.feature-title { font-family: 'Syne', sans-serif; font-size: 1.1rem; font-weight: 700; margin-bottom: 0.5rem; }
.feature-desc { font-size: 0.9rem; color: var(--text2); line-height: 1.6; }

.section-tag {
    display: inline-block;
    background: rgba(200,241,53,0.1);
    color: var(--lime);
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    padding: 0.25rem 0.75rem;
    border-radius: 999px;
    margin-bottom: 1rem;
}
.section-title { font-size: clamp(1.75rem, 3vw, 2.5rem); font-weight: 800; margin-bottom: 0.75rem; }
.section-desc { color: var(--text2); max-width: 520px; line-height: 1.7; }

.footer {
    border-top: 1px solid var(--dark4);
    padding: 2rem 0;
    text-align: center;
    color: var(--muted);
    font-size: 0.85rem;
}

@media (max-width: 900px) {
    .hero-grid { grid-template-columns: 1fr; gap: 3rem; }
    .hero-visual { order: -1; }
    .features-grid { grid-template-columns: 1fr; }
    .hour-grid { grid-template-columns: repeat(5, 1fr); }
}
</style>
@endsection
@section('content')
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-grid">
        <div>
            <div class="hero-tag">🏢 For Schools & Offices</div>
            <h1>Move Every<br><span>Hour.</span><br>Feel Alive.</h1>
            <p class="hero-desc">FitFlow helps desk workers break free from sedentary habits. Choose a micro-workout each hour, track your progress, and build lasting movement habits — right at your desk.</p>
            <div class="hero-cta">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">Go to Dashboard →</a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Start for Free →</a>
                    <a href="{{ route('trainings.index') }}" class="btn btn-secondary btn-lg">Browse Exercises</a>
                @endauth
            </div>
        </div>
        <div class="hero-visual">
            <div class="hour-tracker">
                <div class="hour-tracker-title">📅 Today's Movement — Sample</div>
                <div class="hour-grid">
                    <div class="hour-dot done">9AM</div>
                    <div class="hour-dot done">10</div>
                    <div class="hour-dot done">11</div>
                    <div class="hour-dot done">12</div>
                    <div class="hour-dot active">1PM</div>
                    <div class="hour-dot">2</div>
                    <div class="hour-dot">3</div>
                    <div class="hour-dot">4</div>
                    <div class="hour-dot">5</div>
                </div>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                <div class="mini-card">
                    <div class="mini-card-icon">🔥</div>
                    <div>
                        <div class="mini-card-val">248</div>
                        <div class="mini-card-text">Calories today</div>
                    </div>
                </div>
                <div class="mini-card">
                    <div class="mini-card-icon">⚡</div>
                    <div>
                        <div class="mini-card-val">4/9</div>
                        <div class="mini-card-text">Hours moved</div>
                    </div>
                </div>
                <div class="mini-card">
                    <div class="mini-card-icon">🏆</div>
                    <div>
                        <div class="mini-card-val">12</div>
                        <div class="mini-card-text">Day streak</div>
                    </div>
                </div>
                <div class="mini-card">
                    <div class="mini-card-icon">🧘</div>
                    <div>
                        <div class="mini-card-val">18</div>
                        <div class="mini-card-text">Exercises done</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="features">
    <div class="container">
        <div class="section-tag">Why FitFlow</div>
        <div class="section-title">Designed for the<br>Modern Workplace</div>
        <p class="section-desc">Sitting 8+ hours a day increases risk of chronic disease. FitFlow makes movement effortless and engaging.</p>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">⏰</div>
                <div class="feature-title">Hourly Reminders</div>
                <p class="feature-desc">Smart notifications remind you to move each hour during your work schedule. Never let an hour slip by unmoving.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🎯</div>
                <div class="feature-title">Curated Exercises</div>
                <p class="feature-desc">Expert-designed micro-workouts: stretches, strength, yoga, cardio — all doable at your desk or in a small space.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">⏱️</div>
                <div class="feature-title">Built-in Timer</div>
                <p class="feature-desc">Start, pause, and stop guided timers for each exercise. Your session is automatically logged with calories burned.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <div class="feature-title">Progress Tracking</div>
                <p class="feature-desc">Track your hourly movement, weekly streaks, total calories, and workout history with beautiful dashboards.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">👤</div>
                <div class="feature-title">Health Profile</div>
                <p class="feature-desc">Set your fitness level, health conditions, and work schedule for a personalized movement plan.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🏫</div>
                <div class="feature-title">For Teams</div>
                <p class="feature-desc">Perfect for schools and offices. Admins manage exercise libraries and track employee wellness participation.</p>
            </div>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="container">
        <p>© {{ date('Y') }} FitFlow — Built for healthier workplaces. Move every hour. ●</p>
    </div>
</footer>
@endsection
