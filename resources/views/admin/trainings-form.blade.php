@extends('layouts.app')
@section('title', ($training ? 'Edit' : 'New') . ' Training — Admin')
@section('styles')
<style>
.admin-layout { display:grid; grid-template-columns:220px 1fr; gap:2rem; align-items:start; }
.admin-nav a { display:block; padding:0.6rem 1rem; border-radius:var(--radius-sm); text-decoration:none; color:var(--text2); font-size:0.88rem; font-weight:500; transition:all var(--transition); margin-bottom:0.2rem; }
.admin-nav a:hover { background:var(--dark3); color:var(--lime); }
.admin-nav a.active { background:rgba(200,241,53,0.1); color:var(--lime); }
.admin-nav-section { font-size:0.68rem; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; color:var(--muted); padding:0.75rem 1rem 0.25rem; }
.thumb-preview { width:100%; max-width:300px; aspect-ratio:16/9; border-radius:var(--radius-sm); background:var(--dark3); display:flex; align-items:center; justify-content:center; font-size:3rem; overflow:hidden; border:1px solid var(--dark4); }
.thumb-preview img { width:100%; height:100%; object-fit:cover; }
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
            <a href="{{ route('admin.trainings') }}" class="{{ $training ? '' : 'active' }}">🏋️ Trainings</a>
            <a href="{{ route('admin.trainings.create') }}" class="{{ !$training ? 'active' : '' }}">+ Add Training</a>
            <div class="admin-nav-section">Users</div>
            <a href="{{ route('admin.users') }}">👥 All Users</a>
            <a href="{{ route('admin.sessions') }}">📋 Sessions Log</a>
        </div>
        <div>
            <div class="mb-3 flex justify-between items-center">
                <h1 class="syne" style="font-size:1.5rem; font-weight:800;">{{ $training ? 'Edit Training' : 'Add New Training' }}</h1>
                <a href="{{ route('admin.trainings') }}" class="btn btn-secondary btn-sm">← Back</a>
            </div>

            @if($errors->any())
                <div class="flash flash-error mb-3">
                    @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ $training ? route('admin.trainings.update', $training) : route('admin.trainings.store') }}">
                @csrf
                @if($training) @method('PUT') @endif

                <div class="card mb-3">
                    <div class="card-header"><span class="syne fw-bold">Basic Information</span></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="form-label">Training Name *</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $training?->name) }}" required placeholder="e.g., Desk Shoulder Roll">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Description *</label>
                            <textarea name="description" class="form-control" rows="3" required placeholder="Brief description of the exercise...">{{ old('description', $training?->description) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Step-by-step Instructions</label>
                            <textarea name="instructions" class="form-control" rows="6" placeholder="Each line = one step&#10;1. Stand up from your chair&#10;2. Roll your shoulders backward...">{{ old('instructions', $training?->instructions) }}</textarea>
                            <div class="text-muted text-sm mt-1">One instruction per line. Will be displayed as numbered steps.</div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header"><span class="syne fw-bold">Media</span></div>
                    <div class="card-body">
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Thumbnail URL</label>
                                <input type="url" name="thumbnail" id="thumbUrl" class="form-control" value="{{ old('thumbnail', $training?->thumbnail) }}" placeholder="https://...">
                                <div class="mt-2">
                                    <div class="thumb-preview" id="thumbPreview">
                                        @if($training?->thumbnail)
                                            <img src="{{ $training->thumbnail }}" alt="">
                                        @else
                                            🖼️
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Video URL (YouTube)</label>
                                <input type="url" name="video_url" class="form-control" value="{{ old('video_url', $training?->video_url) }}" placeholder="https://youtube.com/watch?v=...">
                                <div class="text-muted text-sm mt-1">Paste a YouTube URL. The video will be embedded on the training page.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header"><span class="syne fw-bold">Classification & Metrics</span></div>
                    <div class="card-body">
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Category *</label>
                                <select name="category" class="form-control" required>
                                    @foreach(['stretch','strength','cardio','yoga','breathing','posture'] as $cat)
                                    <option value="{{ $cat }}" {{ old('category', $training?->category) === $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Difficulty *</label>
                                <select name="difficulty" class="form-control" required>
                                    @foreach(['easy','moderate','hard'] as $d)
                                    <option value="{{ $d }}" {{ old('difficulty', $training?->difficulty) === $d ? 'selected' : '' }}>{{ ucfirst($d) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Duration (seconds) *</label>
                                <input type="number" name="duration_seconds" class="form-control" value="{{ old('duration_seconds', $training?->duration_seconds ?? 60) }}" min="10" required>
                                <div class="text-muted text-sm mt-1">e.g., 60 = 1 min, 300 = 5 min</div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Calories per Minute *</label>
                                <input type="number" name="calories_per_minute" class="form-control" value="{{ old('calories_per_minute', $training?->calories_per_minute ?? 3) }}" min="1" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Sort Order</label>
                                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $training?->sort_order ?? 0) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header"><span class="syne fw-bold">Equipment & Visibility</span></div>
                    <div class="card-body">
                        <div style="display:flex; flex-direction:column; gap:1rem;">
                            <label style="display:flex; align-items:center; gap:0.75rem; cursor:pointer;">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $training?->is_active ?? true) ? 'checked' : '' }} style="accent-color:var(--lime); width:18px;height:18px;">
                                <span>Active (visible to users)</span>
                            </label>
                            <label style="display:flex; align-items:center; gap:0.75rem; cursor:pointer;">
                                <input type="checkbox" name="requires_equipment" id="reqEquip" value="1" {{ old('requires_equipment', $training?->requires_equipment) ? 'checked' : '' }} style="accent-color:var(--lime); width:18px;height:18px;">
                                <span>Requires equipment</span>
                            </label>
                            <div class="form-group" id="equipField" style="{{ old('requires_equipment', $training?->requires_equipment) ? '' : 'display:none;' }}">
                                <label class="form-label">Equipment needed</label>
                                <input type="text" name="equipment_needed" class="form-control" value="{{ old('equipment_needed', $training?->equipment_needed) }}" placeholder="e.g., resistance band, yoga mat">
                            </div>
                        </div>
                    </div>
                </div>

                <div style="display:flex; gap:1rem; flex-wrap:wrap;">
                    <button type="submit" class="btn btn-primary btn-lg">{{ $training ? 'Update Training' : 'Create Training' }}</button>
                    <a href="{{ route('admin.trainings') }}" class="btn btn-secondary btn-lg">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
document.getElementById('thumbUrl')?.addEventListener('input', function() {
    const preview = document.getElementById('thumbPreview');
    if (this.value) {
        preview.innerHTML = `<img src="${this.value}" alt="" onerror="this.parentNode.innerHTML='🖼️'">`;
    } else {
        preview.innerHTML = '🖼️';
    }
});
document.getElementById('reqEquip')?.addEventListener('change', function() {
    document.getElementById('equipField').style.display = this.checked ? '' : 'none';
});
</script>
@endsection
