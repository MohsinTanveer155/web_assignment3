<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

/**
 * Task Management Routes
 * RESTful routing for complete CRUD operations
 */

// Redirect root to tasks index
Route::redirect('/', '/tasks');

// Task Resource Routes - provides all CRUD operations
Route::resource('tasks', TaskController::class);

// Additional filtering routes
Route::get('tasks/filter/priority/{priority}', [TaskController::class, 'filterByPriority'])
    ->name('tasks.filter.priority');

Route::get('tasks/filter/status/{status}', [TaskController::class, 'filterByStatus'])
    ->name('tasks.filter.status');

// AJAX status update route
Route::patch('tasks/{task}/status', [TaskController::class, 'updateStatus'])
    ->name('tasks.updateStatus');
