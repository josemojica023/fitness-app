<?php
namespace App\Http\Controllers;

use App\Models\Training;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
    public function index(Request $request)
    {
        $query = Training::active()->orderBy('sort_order');

        if ($request->category) {
            $query->byCategory($request->category);
        }
        if ($request->difficulty) {
            $query->where('difficulty', $request->difficulty);
        }
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $trainings = $query->paginate(12);
        $categories = ['stretch', 'strength', 'cardio', 'yoga', 'breathing', 'posture'];

        return view('trainings.index', compact('trainings', 'categories'));
    }

    public function show(Training $training)
    {
        $related = Training::active()
            ->where('category', $training->category)
            ->where('id', '!=', $training->id)
            ->limit(3)
            ->get();

        return view('trainings.show', compact('training', 'related'));
    }
}
