<?php
namespace App\Http\Controllers;

use App\Models\Training;
use App\Models\User;
use App\Models\WorkoutSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'     => User::where('role', 'user')->count(),
            'total_trainings' => Training::count(),
            'sessions_today'  => WorkoutSession::whereDate('session_date', today())->count(),
            'active_users'    => WorkoutSession::whereDate('session_date', today())
                ->distinct('user_id')->count('user_id'),
        ];

        $recentSessions = WorkoutSession::with(['user', 'training'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentSessions'));
    }

    public function users()
    {
        $users = User::where('role', 'user')
            ->withCount('workoutSessions')
            ->orderByDesc('created_at')
            ->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function trainings()
    {
        $trainings = Training::withCount('workoutSessions')
            ->orderBy('sort_order')
            ->paginate(20);
        return view('admin.trainings', compact('trainings'));
    }

    public function createTraining()
    {
        return view('admin.trainings-form', ['training' => null]);
    }

    public function storeTraining(Request $request)
    {
        $validated = $request->validate([
            'name'               => 'required|string|max:255',
            'description'        => 'required|string',
            'instructions'       => 'nullable|string',
            'thumbnail'          => 'nullable|url',
            'video_url'          => 'nullable|url',
            'category'           => 'required|in:stretch,strength,cardio,yoga,breathing,posture',
            'difficulty'         => 'required|in:easy,moderate,hard',
            'duration_seconds'   => 'required|integer|min:10',
            'calories_per_minute'=> 'required|integer|min:1',
            'requires_equipment' => 'nullable|boolean',
            'equipment_needed'   => 'nullable|string|max:255',
            'is_active'          => 'nullable|boolean',
            'sort_order'         => 'nullable|integer',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['requires_equipment'] = $request->boolean('requires_equipment');

        Training::create($validated);

        return redirect()->route('admin.trainings')->with('success', 'Training created successfully!');
    }

    public function editTraining(Training $training)
    {
        return view('admin.trainings-form', compact('training'));
    }

    public function updateTraining(Request $request, Training $training)
    {
        $validated = $request->validate([
            'name'               => 'required|string|max:255',
            'description'        => 'required|string',
            'instructions'       => 'nullable|string',
            'thumbnail'          => 'nullable|url',
            'video_url'          => 'nullable|url',
            'category'           => 'required|in:stretch,strength,cardio,yoga,breathing,posture',
            'difficulty'         => 'required|in:easy,moderate,hard',
            'duration_seconds'   => 'required|integer|min:10',
            'calories_per_minute'=> 'required|integer|min:1',
            'requires_equipment' => 'nullable|boolean',
            'equipment_needed'   => 'nullable|string|max:255',
            'is_active'          => 'nullable|boolean',
            'sort_order'         => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['requires_equipment'] = $request->boolean('requires_equipment');

        $training->update($validated);

        return redirect()->route('admin.trainings')->with('success', 'Training updated successfully!');
    }

    public function destroyTraining(Training $training)
    {
        $training->delete();
        return back()->with('success', 'Training deleted.');
    }

    public function sessions()
    {
        $sessions = WorkoutSession::with(['user', 'training'])
            ->orderByDesc('session_date')
            ->paginate(30);
        return view('admin.sessions', compact('sessions'));
    }

    public function reports()
    {
        $topTrainings = Training::withCount(['workoutSessions as completed_count' => function ($q) {
            $q->where('status', 'completed');
        }])->orderByDesc('completed_count')->limit(10)->get();

        $dailyActivity = WorkoutSession::where('status', 'completed')
            ->selectRaw('session_date, COUNT(*) as count, SUM(calories_burned) as total_calories')
            ->groupBy('session_date')
            ->orderByDesc('session_date')
            ->limit(30)
            ->get();

        return view('admin.reports', compact('topTrainings', 'dailyActivity'));
    }
}
