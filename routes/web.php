<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WorkoutSessionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Authenticated user routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Trainings (browse)
    Route::get('/trainings', [TrainingController::class, 'index'])->name('trainings.index');
    Route::get('/trainings/{training}', [TrainingController::class, 'show'])->name('trainings.show');

    // Workout Sessions
    Route::get('/workout/start/{training}', [WorkoutSessionController::class, 'start'])->name('workout.start');
    Route::post('/workout/record', [WorkoutSessionController::class, 'record'])->name('workout.record');
    Route::get('/workout/history', [WorkoutSessionController::class, 'history'])->name('workout.history');
    Route::get('/workout/today-status', [WorkoutSessionController::class, 'todayStatus'])->name('workout.today-status');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/trainings', [AdminController::class, 'trainings'])->name('trainings');
    Route::get('/trainings/create', [AdminController::class, 'createTraining'])->name('trainings.create');
    Route::post('/trainings', [AdminController::class, 'storeTraining'])->name('trainings.store');
    Route::get('/trainings/{training}/edit', [AdminController::class, 'editTraining'])->name('trainings.edit');
    Route::put('/trainings/{training}', [AdminController::class, 'updateTraining'])->name('trainings.update');
    Route::delete('/trainings/{training}', [AdminController::class, 'destroyTraining'])->name('trainings.destroy');
    Route::get('/sessions', [AdminController::class, 'sessions'])->name('sessions');
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
});
