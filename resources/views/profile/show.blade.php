@extends('layouts.app')
@section('title', 'My Profile — FitFlow')
@section('styles')
<style>
.profile-grid { display:grid; grid-template-columns:280px 1fr; gap:2rem; align-items:start; }
.profile-sidebar { position:sticky; top:80px; }
.avatar-circle {
    width:100px; height:100px; border-radius:50%;
    background:linear-gradient(135deg, rgba(200,241,53,0.2), rgba(200,241,53,0.05));
    border:2px solid rgba(200,241,53,0.3);
    display:flex; align-items:center; justify-content:center;
    font-size:2.5rem; font-weight:800; font-family:'Syne',sans-serif;
    color:var(--lime); margin:0 auto 1rem;
}
.profile-nav { display:flex; flex-direction:column; gap:0.25rem; margin-top:1.5rem; }
.profile-nav a {
    padding:0.6rem 0.85rem; border-radius:var(--radius-sm);
    text-decoration:none; color:var(--text2); font-size:0.9rem; font-weight:500;
    transition:all var(--transition);
}
.profile-nav a:hover, .profile-nav a.active { background:var(--dark3); color:var(--lime); }
.section-divider { margin:2rem 0 1.25rem; padding-bottom:0.5rem; border-bottom:1px solid var(--dark4); font-family:'Syne',sans-serif; font-size:0.8rem; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; color:var(--muted); }
@media (max-width:768px) { .profile-grid { grid-template-columns:1fr; } .profile-sidebar { position:static; } }
</style>
@endsection
@section('content')
<div class="container page">
    <div class="profile-grid">
        <!-- SIDEBAR -->
        <div class="profile-sidebar">
            <div class="card" style="text-align:center; padding:2rem 1.5rem;">
                <div class="avatar-circle">{{ substr($user->name, 0, 1) }}</div>
                <div class="syne fw-bold" style="font-size:1.1rem;">{{ $user->name }}</div>
                <div class="text-muted text-sm">{{ $user->email }}</div>
                @if($user->job_title)
                    <div class="text-sm mt-1" style="color:var(--lime);">{{ $user->job_title }}</div>
                @endif
                @if($user->company)
                    <div class="text-muted text-sm">{{ $user->company }}</div>
                @endif
                @if($user->bmi)
                <div style="margin-top:1rem; display:grid; grid-template-columns:1fr 1fr; gap:0.5rem; text-align:center;">
                    <div style="background:var(--dark3); padding:0.6rem; border-radius:var(--radius-sm);">
                        <div style="font-weight:700; color:var(--lime);">{{ $user->bmi }}</div>
                        <div style="font-size:0.68rem; color:var(--muted); text-transform:uppercase;">BMI</div>
                    </div>
                    <div style="background:var(--dark3); padding:0.6rem; border-radius:var(--radius-sm);">
                        <div style="font-weight:700; color:var(--lime);">{{ $user->age ?? '—' }}</div>
                        <div style="font-size:0.68rem; color:var(--muted); text-transform:uppercase;">Age</div>
                    </div>
                </div>
                <div class="text-sm mt-1" style="color:var(--muted);">BMI Status: <span style="color:var(--lime);">{{ $user->bmi_status }}</span></div>
                @endif
                <div class="profile-nav">
                    <a href="{{ route('dashboard') }}">📊 Dashboard</a>
                    <a href="{{ route('workout.history') }}">📋 Workout History</a>
                    <a href="{{ route('trainings.index') }}">🏃 Browse Exercises</a>
                </div>
            </div>
        </div>

        <!-- FORM -->
        <div>
            @if(session('success'))
                <div class="flash flash-success mb-3">✅ {{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="flash flash-error mb-3">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <div class="card mb-3">
                    <div class="card-header"><span class="syne fw-bold">👤 Personal Information</span></div>
                    <div class="card-body">
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Job Title</label>
                                <input type="text" name="job_title" class="form-control" value="{{ old('job_title', $user->job_title) }}" placeholder="Software Engineer">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Company / School</label>
                                <input type="text" name="company" class="form-control" value="{{ old('company', $user->company) }}" placeholder="Acme Corp">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Department</label>
                                <input type="text" name="department" class="form-control" value="{{ old('department', $user->department) }}" placeholder="Engineering">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Date of Birth</label>
                                <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Gender</label>
                                <select name="gender" class="form-control">
                                    <option value="">Prefer not to say</option>
                                    <option value="male" {{ old('gender', $user->gender) === 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender', $user->gender) === 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender', $user->gender) === 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header"><span class="syne fw-bold">🏥 Health Details</span></div>
                    <div class="card-body">
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Height (cm)</label>
                                <input type="number" name="height_cm" class="form-control" value="{{ old('height_cm', $user->height_cm) }}" placeholder="170" step="0.1">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Weight (kg)</label>
                                <input type="number" name="weight_kg" class="form-control" value="{{ old('weight_kg', $user->weight_kg) }}" placeholder="70" step="0.1">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Fitness Level</label>
                                <select name="fitness_level" class="form-control">
                                    <option value="beginner" {{ old('fitness_level', $user->fitness_level) === 'beginner' ? 'selected' : '' }}>Beginner</option>
                                    <option value="intermediate" {{ old('fitness_level', $user->fitness_level) === 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                                    <option value="advanced" {{ old('fitness_level', $user->fitness_level) === 'advanced' ? 'selected' : '' }}>Advanced</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Daily Sitting Hours</label>
                                <input type="number" name="daily_sitting_hours" class="form-control" value="{{ old('daily_sitting_hours', $user->daily_sitting_hours) }}" min="1" max="16">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Health Conditions / Notes</label>
                            <textarea name="health_conditions" class="form-control" rows="3" placeholder="e.g., lower back pain, asthma, knee issues...">{{ old('health_conditions', $user->health_conditions) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header"><span class="syne fw-bold">⚙️ Work Schedule & Notifications</span></div>
                    <div class="card-body">
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Work Start Time</label>
                                <input type="time" name="work_start_time" class="form-control" value="{{ old('work_start_time', $user->work_start_time) }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Work End Time</label>
                                <input type="time" name="work_end_time" class="form-control" value="{{ old('work_end_time', $user->work_end_time) }}">
                            </div>
                        </div>
                        <div style="display:flex; align-items:center; gap:0.75rem;">
                            <input type="checkbox" name="hourly_notifications" id="hourly_notif" value="1" {{ $user->hourly_notifications ? 'checked' : '' }} style="accent-color:var(--lime); width:18px; height:18px;">
                            <label for="hourly_notif" style="font-size:0.9rem;">Enable hourly movement reminders during work hours</label>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header"><span class="syne fw-bold">🔒 Change Password</span></div>
                    <div class="card-body">
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">New Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat new password">
                            </div>
                        </div>
                    </div>
                </div>

                <div style="display:flex; gap:1rem; flex-wrap:wrap;">
                    <button type="submit" class="btn btn-primary btn-lg">Save Changes</button>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-lg">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
