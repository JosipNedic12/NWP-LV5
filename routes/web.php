<?php

use App\Http\Controllers\Admin\UserRoleController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// promjena jezika
Route::get('/locale/{locale}', function ($locale) {
    if (!in_array($locale, ['hr', 'en'])) {
        $locale = 'hr';
    }
    session(['locale' => $locale]);
    return back();
})->name('locale.switch');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // ADMIN
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/users', [UserRoleController::class, 'index'])->name('admin.users.index');
        Route::post('/admin/users/{user}/role', [UserRoleController::class, 'update'])->name('admin.users.updateRole');
    });

    // NASTAVNIK
    Route::middleware('role:nastavnik')->group(function () {
        Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
        Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
        Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
        Route::get('/tasks/{task}/applications', [TaskController::class, 'applications'])->name('tasks.applications');

        Route::post('/applications/{application}/accept', [ApplicationController::class, 'accept'])->name('applications.accept');
    });

    // STUDENT
    Route::middleware('role:student')->group(function () {
        Route::get('/student/tasks', [TaskController::class, 'studentIndex'])->name('student.tasks.index');
        Route::post('/student/tasks/{task}/apply', [TaskController::class, 'apply'])->name('student.tasks.apply');
    });

    // Breeze profile rute
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
