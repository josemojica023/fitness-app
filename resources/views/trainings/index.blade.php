@extends('layouts.app')
@section('title', 'Exercises — FitFlow')
@section('styles')
<style>
.page-hero {
    padding: 2.5rem 0 2rem;
    border-bottom: 1px solid var(--dark4);
    margin-bottom: 2rem;
}
.filters {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    margin-bottom: 2rem;
    align-items: center;
}
.filter-btn {
    padding: 0.4rem 1rem;
    border-radius: 999px;
    font-size: 0.82rem;
    font-weight: 600;
    border: 1px solid var(--dark4);
    background: var(--dark2);
    color: var(--text2);
    cursor: pointer;
    text-decoration: none;
    transition: all var(--transition);
    text-transform: capitalize;
}
.filter-btn:hover { border-color: var(--lime); color: var(--lime); }
.filter-btn.active { background: var(--lime); color: var(--dark); border-color: var(--lime); }
.search-wrap { position: relative; flex: 1; max-width: 280px; }
.search-wrap input { padding-left: 2.2rem; }
.search-icon { position: absolute; left: 0.75rem; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: 0.9rem; pointer-events: none; }

.training-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 1.25rem;
}
.training-card {
    background: var(--dark2);
    border: 1px solid var(--dark4);
    border-radius: var(--radius);
    overflow: hidden;
    transition: border-color var(--transition), transform var(--transition), box-shadow var(--transition);
    text-decoration: none;
    color: inherit;
    display: flex;
    flex-direction: column;
}
.training-card:hover {
    border-color: rgba(200,241,53,0.35);
    transform: translateY(-4px);
    box-shadow: 0 12px 32px rgba(0,0,0,0.3);
}
.card-thumb {
    height: 160px;
    background: var(--dark3);
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 4rem;
}
.card-thumb img { width: 100%; height: 100%; object-fit: cover; }
.card-thumb::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(14,14,14,0.6) 0%, transparent 50%);
    pointer-events: none;
}
.card-badges {
    position: absolute;
    top: 0.6rem;
    left: 0.6rem;
    right: 0.6rem;
    display: flex;
    gap: 0.4rem;
    flex-wrap: wrap;
}
.card-content { padding: 1.1rem; flex: 1; display: flex; flex-direction: column; }
.card-name { font-family:'Syne',sans-serif; font-weight:700; font-size:1rem; margin-bottom:0.4rem; line-height:1.3; }
.card-desc { font-size:0.82rem; color:var(--text2); line-height:1.5; flex:1; margin-bottom:0.9rem;
    display: -webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
.card-footer { display:flex; justify-content:space-between; align-items:center; }
.card-meta { font-size:0.78rem; color:var(--muted); }
.card-action { font-size:0.8rem; font-weight:700; color:var(--lime); }

.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    color: var(--muted);
}
.empty-state .icon { font-size: 3rem; margin-bottom: 1rem; }

@media (max-width: 480px) {
    .training-grid { grid-template-columns: 1fr; }
    .filters { gap: 0.5rem; }
    .search-wrap { max-width: 100%; flex: none; width: 100%; }
}
</style>
@endsection
@section('content')
<div class="container page">
    <div class="page-hero">
        <div class="section-tag">Library</div>
        <h1 class="section-title">Exercise Library</h1>
        <p class="text-muted" style="max-width:500px;">Choose a micro-workout for your movement break. Each exercise is designed to be done in your office or school.</p>
    </div>

    <form method="GET" action="{{ route('trainings.index') }}">
        <div class="filters">
            <div class="search-wrap">
                <span class="search-icon">🔍</span>
                <input type="text" name="search" class="form-control" placeholder="Search exercises..." value="{{ request('search') }}">
            </div>
            <a href="{{ route('trainings.index') }}" class="filter-btn {{ !request('category') ? 'active' : '' }}">All</a>
            @foreach($categories as $cat)
                <a href="{{ route('trainings.index', array_merge(request()->except('category', 'page'), ['category' => $cat])) }}"
                   class="filter-btn {{ request('category') === $cat ? 'active' : '' }}">
                   {{ ucfirst($cat) }}
                </a>
            @endforeach
            <select name="difficulty" class="form-control" style="width:auto; padding: 0.4rem 0.75rem;">
                <option value="">All Levels</option>
                <option value="easy" {{ request('difficulty') === 'easy' ? 'selected' : '' }}>Easy</option>
                <option value="moderate" {{ request('difficulty') === 'moderate' ? 'selected' : '' }}>Moderate</option>
                <option value="hard" {{ request('difficulty') === 'hard' ? 'selected' : '' }}>Hard</option>
            </select>
            <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
        </div>
    </form>

    @if($trainings->count() > 0)
        <div class="training-grid">
            @foreach($trainings as $training)
            <a href="{{ route('trainings.show', $training) }}" class="training-card">
                <div class="card-thumb">
                    @if($training->thumbnail)
                        <img src="{{ $training->thumbnail }}" alt="{{ $training->name }}" loading="lazy">
                    @else
                        {{ $training->category_icon }}
                    @endif
                    <div class="card-badges">
                        <span class="badge badge-{{ $training->category }}">{{ $training->category }}</span>
                        <span class="badge badge-{{ $training->difficulty }}">{{ $training->difficulty }}</span>
                    </div>
                </div>
                <div class="card-content">
                    <div class="card-name">{{ $training->name }}</div>
                    <div class="card-desc">{{ $training->description }}</div>
                    <div class="card-footer">
                        <div class="card-meta">
                            ⏱ {{ $training->duration_formatted }} &nbsp; 🔥 {{ $training->calories_per_minute }} cal/min
                        </div>
                        <span class="card-action">Start →</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        <div class="mt-4">{{ $trainings->appends(request()->query())->links() }}</div>
    @else
        <div class="empty-state">
            <div class="icon">🔍</div>
            <h3>No exercises found</h3>
            <p class="mt-1">Try adjusting your filters or <a href="{{ route('trainings.index') }}" style="color:var(--lime);">clear all</a>.</p>
        </div>
    @endif
</div>
@endsection
