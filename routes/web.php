<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Requests\RequestController;
use App\Http\Controllers\Requests\ApprovalController;
use App\Http\Controllers\Tasks\TaskController;
use App\Http\Controllers\Tasks\AssignmentController;
use App\Http\Controllers\Calendar\EventController;
use App\Http\Controllers\Notifications\NotificationController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Reports\ReportController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Requests
    Route::resource('requests', RequestController::class);
    Route::get('/requests/{request}/partial', [RequestController::class, 'partial'])->name('requests.partial');
    Route::post('/requests/{request}/approve', [ApprovalController::class, 'approve'])->name('requests.approve');
    Route::post('/requests/{request}/reject', [ApprovalController::class, 'reject'])->name('requests.reject');
    Route::post('/requests/{request}/clarify', [ApprovalController::class, 'clarify'])->name('requests.clarify');
    Route::post('/requests/{request}/close', [RequestController::class, 'close'])->name('requests.close');
    Route::post('/requests/{request}/reopen', [RequestController::class, 'reopen'])->name('requests.reopen');

    // Tasks
    Route::resource('tasks', TaskController::class);
    Route::get('/tasks/{task}/partial', [TaskController::class, 'partial'])->name('tasks.partial');
    Route::post('/tasks/{task}/assign', [AssignmentController::class, 'assign'])->name('tasks.assign');
    Route::post('/tasks/{task}/escalate', [TaskController::class, 'escalate'])->name('tasks.escalate');
    Route::post('/tasks/{task}/progress', [TaskController::class, 'updateProgress'])->name('tasks.progress');

    // Calendar & Events
    Route::resource('calendar', EventController::class);
    Route::get('/calendars/{calendar}/partial', [EventController::class, 'partial'])->name('calendar.partial');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::get('/notifications/poll', [NotificationController::class, 'poll'])->name('notifications.poll');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    // Admin Settings (Units, Locations, Users)
    Route::middleware('is_admin')->group(function () {
        Route::resource('admin/units', UnitController::class, ['as' => 'admin']);
        Route::resource('admin/locations', LocationController::class, ['as' => 'admin']);
        Route::resource('admin/users', \App\Http\Controllers\Admin\UserController::class, ['as' => 'admin']);
    });
    // Profile Settings
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Note: The password.update route is already inside auth.php created by Breeze, so we just use that.
});

require __DIR__ . '/auth.php';
