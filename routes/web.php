<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Dashboard Overview (Main landing page)
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Projects CRUD Resources
Route::resource('projects', ProjectController::class);

// Tasks CRUD Resource Operations
Route::resource('tasks', TaskController::class)->only(['store', 'update', 'destroy']);
