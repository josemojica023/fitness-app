<?php
// DashboardController.php
namespace App\Http\Controllers;

use App\Models\Training;
use App\Models\WorkoutSession;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $today = today();
        $currentHour = now()->hour;

        $todaySessions = $user->workoutSessions()
            ->with('training')
            ->whereDate('session_date', $today)
            ->orderBy('hour_slot')
            ->get();

        $completedHours = $todaySessions->where('status', 'completed')->pluck('hour_slot')->toArray();

        // Work hours (e.g. 9-18)
        $workStart = (int) explode(':', $user->work_start_time)[0];
        $workEnd   = (int) explode(':', $user->work_end_time)[0];
        $workHours = range($workStart, $workEnd - 1);

        // Suggested trainings for current hour
        $suggestedTrainings = Training::active()
            ->inRandomOrder()
            ->limit(3)
            ->get();

        // Weekly stats
        $weekStart = Carbon::now()->startOfWeek();
        $weeklySessions = $user->workoutSessions()
            ->where('status', 'completed')
            ->whereBetween('session_date', [$weekStart, today()])
            ->get();

        $weeklyStats = [];
        for ($i = 0; $i < 7; $i++) {
            $date = $weekStart->copy()->addDays($i);
            $weeklyStats[] = [
                'date'  => $date->format('D'),
                'count' => $weeklySessions->where('session_date', $date->toDateString())->count(),
            ];
        }

        $totalCaloriesToday = $todaySessions->where('status', 'completed')->sum('calories_burned');

        return view('dashboard.index', compact(
            'user', 'todaySessions', 'completedHours', 'workHours',
            'currentHour', 'suggestedTrainings', 'weeklyStats', 'totalCaloriesToday'
        ));
    }
}
