<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Training extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'instructions', 'thumbnail',
        'video_url', 'category', 'difficulty', 'duration_seconds',
        'calories_per_minute', 'is_active', 'requires_equipment',
        'equipment_needed', 'sort_order', 'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'requires_equipment' => 'boolean',
    ];

    public function workoutSessions()
    {
        return $this->hasMany(WorkoutSession::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getDurationMinutesAttribute(): float
    {
        return round($this->duration_seconds / 60, 1);
    }

    public function getDurationFormattedAttribute(): string
    {
        $minutes = intdiv($this->duration_seconds, 60);
        $seconds = $this->duration_seconds % 60;
        return $seconds > 0 ? "{$minutes}m {$seconds}s" : "{$minutes}m";
    }

    public function getCategoryColorAttribute(): string
    {
        return match($this->category) {
            'stretch'   => '#10b981',
            'strength'  => '#ef4444',
            'cardio'    => '#f59e0b',
            'yoga'      => '#8b5cf6',
            'breathing' => '#06b6d4',
            'posture'   => '#ec4899',
            default     => '#6b7280',
        };
    }

    public function getCategoryIconAttribute(): string
    {
        return match($this->category) {
            'stretch'   => '🤸',
            'strength'  => '💪',
            'cardio'    => '🏃',
            'yoga'      => '🧘',
            'breathing' => '🌬️',
            'posture'   => '🧍',
            default     => '⚡',
        };
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public static function boot()
    {
        parent::boot();
        static::creating(function ($training) {
            $training->slug = Str::slug($training->name);
        });
    }
}
