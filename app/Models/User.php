<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Carbon\Carbon;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'avatar',
        'job_title', 'company', 'department', 'date_of_birth',
        'gender', 'height_cm', 'weight_kg', 'fitness_level',
        'health_conditions', 'daily_sitting_hours', 'hourly_notifications',
        'work_start_time', 'work_end_time',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'date_of_birth' => 'date',
        'hourly_notifications' => 'boolean',
        'password' => 'hashed',
    ];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function workoutSessions()
    {
        return $this->hasMany(WorkoutSession::class);
    }

    public function todaySessions()
    {
        return $this->workoutSessions()->whereDate('session_date', today());
    }

    public function getBmiAttribute(): ?float
    {
        if ($this->height_cm && $this->weight_kg) {
            $heightM = $this->height_cm / 100;
            return round($this->weight_kg / ($heightM * $heightM), 1);
        }
        return null;
    }

    public function getBmiStatusAttribute(): string
    {
        $bmi = $this->bmi;
        if (!$bmi) return 'Unknown';
        if ($bmi < 18.5) return 'Underweight';
        if ($bmi < 25) return 'Normal';
        if ($bmi < 30) return 'Overweight';
        return 'Obese';
    }

    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth ? $this->date_of_birth->age : null;
    }

    public function getTodayCompletedHoursAttribute(): array
    {
        return $this->todaySessions()
            ->where('status', 'completed')
            ->pluck('hour_slot')
            ->toArray();
    }

    public function getTotalWorkoutsAttribute(): int
    {
        return $this->workoutSessions()->where('status', 'completed')->count();
    }

    public function getStreakDaysAttribute(): int
    {
        $streak = 0;
        $date = Carbon::today();
        while (true) {
            $hasSession = $this->workoutSessions()
                ->whereDate('session_date', $date)
                ->where('status', 'completed')
                ->exists();
            if (!$hasSession) break;
            $streak++;
            $date->subDay();
        }
        return $streak;
    }
}
