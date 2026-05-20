<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users,email,' . $user->id,
            'job_title'             => 'nullable|string|max:255',
            'company'               => 'nullable|string|max:255',
            'department'            => 'nullable|string|max:255',
            'date_of_birth'         => 'nullable|date|before:today',
            'gender'                => 'nullable|in:male,female,other',
            'height_cm'             => 'nullable|numeric|min:50|max:300',
            'weight_kg'             => 'nullable|numeric|min:20|max:500',
            'fitness_level'         => 'nullable|in:beginner,intermediate,advanced',
            'health_conditions'     => 'nullable|string|max:1000',
            'daily_sitting_hours'   => 'nullable|integer|min:1|max:16',
            'hourly_notifications'  => 'nullable|boolean',
            'work_start_time'       => 'nullable|date_format:H:i',
            'work_end_time'         => 'nullable|date_format:H:i',
            'password'              => 'nullable|confirmed|min:8',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['hourly_notifications'] = $request->boolean('hourly_notifications');

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully!');
    }
}
