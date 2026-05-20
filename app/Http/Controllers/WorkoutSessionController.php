<?php
namespace App\Http\Controllers;

use App\Models\Training;
use App\Models\WorkoutSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class WorkoutSessionController extends Controller
{
    public function start(Training $training)
    {
        return view('workout.timer', compact('training'));
    }

    public function record(Request $request)
    {
        $validated = $request->validate([
            'training_id'      => 'required|exists:trainings,id',
            'duration_seconds' => 'required|integer|min:1',
            'status'           => 'required|in:completed,partial',
            'rating'           => 'nullable|integer|min:1|max:5',
            'notes'            => 'nullable|string|max:500',
        ]);

        $user = Auth::user();
        $training = Training::find($validated['training_id']);
        $now = Carbon::now();

        // Calculate calories
        $durationMinutes = $validated['duration_seconds'] / 60;
        $calories = round($training->calories_per_minute * $durationMinutes);

        $session = WorkoutSession::create([
            'user_id'          => $user->id,
            'training_id'      => $validated['training_id'],
            'duration_seconds' => $validated['duration_seconds'],
            'calories_burned'  => $calories,
            'status'           => $validated['status'],
            'hour_slot'        => $now->hour,
            'session_date'     => $now->toDateString(),
            'started_at'       => $now->subSeconds($validated['duration_seconds']),
            'completed_at'     => $validated['status'] === 'completed' ? $now : null,
            'notes'            => $validated['notes'] ?? null,
            'rating'           => $validated['rating'] ?? null,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success'  => true,
                'session'  => $session,
                'calories' => $calories,
                'message'  => 'Great job! Session recorded successfully.',
            ]);
        }

        return redirect()->route('dashboard')
            ->with('success', "Workout complete! You burned {$calories} calories. Keep it up! 🎉");
    }

    public function history()
    {
        $user = Auth::user();
        $sessions = $user->workoutSessions()
            ->with('training')
            ->orderByDesc('session_date')
            ->orderByDesc('hour_slot')
            ->paginate(20);

        $stats = [
            'total_sessions'  => $user->workoutSessions()->where('status', 'completed')->count(),
            'total_calories'  => $user->workoutSessions()->where('status', 'completed')->sum('calories_burned'),
            'total_minutes'   => round($user->workoutSessions()->where('status', 'completed')->sum('duration_seconds') / 60),
            'streak_days'     => $user->streak_days,
            'this_week'       => $user->workoutSessions()
                ->where('status', 'completed')
                ->whereBetween('session_date', [now()->startOfWeek(), now()])
                ->count(),
        ];

        return view('workout.history', compact('sessions', 'stats'));
    }

    public function todayStatus()
    {
        $user = Auth::user();
        $completedHours = $user->workoutSessions()
            ->whereDate('session_date', today())
            ->where('status', 'completed')
            ->pluck('hour_slot')
            ->toArray();

        return response()->json(['completed_hours' => $completedHours]);
    }
}
