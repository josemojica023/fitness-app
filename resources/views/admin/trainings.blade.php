@extends('layouts.app')
@section('title', 'Manage Trainings — Admin')
@section('styles')
<style>
.admin-layout { display:grid; grid-template-columns:220px 1fr; gap:2rem; align-items:start; }
.admin-nav { position:sticky; top:80px; }
.admin-nav a { display:block; padding:0.6rem 1rem; border-radius:var(--radius-sm); text-decoration:none; color:var(--text2); font-size:0.88rem; font-weight:500; transition:all var(--transition); margin-bottom:0.2rem; }
.admin-nav a:hover { background:var(--dark3); color:var(--lime); }
.admin-nav a.active { background:rgba(200,241,53,0.1); color:var(--lime); }
.admin-nav-section { font-size:0.68rem; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; color:var(--muted); padding:0.75rem 1rem 0.25rem; }
.toggle { position:relative; display:inline-block; width:36px; height:20px; }
.toggle input { display:none; }
.toggle-slider { position:absolute; inset:0; background:var(--dark4); border-radius:999px; cursor:pointer; transition:0.2s; }
.toggle input:checked + .toggle-slider { background:var(--lime); }
.toggle-slider::before { content:''; position:absolute; width:14px; height:14px; left:3px; top:3px; background:white; border-radius:50%; transition:0.2s; }
.toggle input:checked + .toggle-slider::before { transform:translateX(16px); }
@media (max-width:900px) { .admin-layout { grid-template-columns:1fr; } .admin-nav { position:static; } }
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
            <a href="{{ route('admin.trainings') }}" class="active">🏋️ Trainings</a>
            <a href="{{ route('admin.trainings.create') }}">+ Add Training</a>
            <div class="admin-nav-section">Users</div>
            <a href="{{ route('admin.users') }}">👥 All Users</a>
            <a href="{{ route('admin.sessions') }}">📋 Sessions Log</a>
        </div>
        <div>
            @if(session('success'))
                <div class="flash flash-success mb-3">✅ {{ session('success') }}</div>
            @endif
            <div class="flex justify-between items-center mb-3" style="flex-wrap:wrap; gap:1rem;">
                <div>
                    <h1 class="syne" style="font-size:1.5rem; font-weight:800;">Manage Trainings</h1>
                    <p class="text-muted text-sm">{{ $trainings->total() }} total exercises in library</p>
                </div>
                <a href="{{ route('admin.trainings.create') }}" class="btn btn-primary">+ Add Training</a>
            </div>

            <div class="card">
                <div style="overflow-x:auto;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Training</th>
                                <th>Category</th>
                                <th>Difficulty</th>
                                <th>Duration</th>
                                <th>Uses</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($trainings as $t)
                            <tr>
                                <td>
                                    <div style="display:flex; align-items:center; gap:0.6rem;">
                                        <div style="width:40px;height:40px;border-radius:8px;background:var(--dark3);display:flex;align-items:center;justify-content:center;font-size:1.25rem;flex-shrink:0;overflow:hidden;">
                                            @if($t->thumbnail)<img src="{{ $t->thumbnail }}" style="width:100%;height:100%;object-fit:cover;" alt="">@else{{ $t->category_icon }}@endif
                                        </div>
                                        <div>
                                            <div style="font-weight:600; font-size:0.9rem;">{{ $t->name }}</div>
                                            <div class="text-muted" style="font-size:0.72rem;">{{ Str::limit($t->description, 50) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge badge-{{ $t->category }}">{{ $t->category }}</span></td>
                                <td><span class="badge badge-{{ $t->difficulty }}">{{ $t->difficulty }}</span></td>
                                <td style="font-size:0.88rem;">{{ $t->duration_formatted }}</td>
                                <td style="font-size:0.88rem; color:var(--lime);">{{ $t->workout_sessions_count }}</td>
                                <td>
                                    <span class="badge" style="{{ $t->is_active ? 'background:rgba(34,197,94,0.15);color:#86efac;' : 'background:rgba(255,68,68,0.1);color:#fca5a5;' }}">
                                        {{ $t->is_active ? 'Active' : 'Hidden' }}
                                    </span>
                                </td>
                                <td>
                                    <div style="display:flex; gap:0.4rem; flex-wrap:wrap;">
                                        <a href="{{ route('admin.trainings.edit', $t) }}" class="btn btn-secondary btn-sm">Edit</a>
                                        <form method="POST" action="{{ route('admin.trainings.destroy', $t) }}" onsubmit="return confirm('Delete this training?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Del</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div style="padding:1rem 1.5rem;">{{ $trainings->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
