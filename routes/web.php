<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AuthController;
use App\Models\Task;
use App\Models\User;

Route::get('/', function () {
    return redirect()->route('tasks.index');
});

// Route tamu (belum login): Register dan Login
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

// Route yang hanya dapat diakses setelah login
Route::middleware('auth')->group(function () {

    Route::resource('tasks', TaskController::class);

    Route::patch('/tasks/{task}/status', [TaskController::class, 'toggleStatus'])
        ->name('tasks.toggleStatus');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Route khusus administrator
    Route::get('/admin', function () {
        return view('admin.index', [
            'totalUsers' => User::count(),
            'totalTasks' => Task::count(),
            'completedTasks' => Task::where('is_completed', true)->count(),
        ]);
    })->middleware('role:admin')->name('admin');
});

